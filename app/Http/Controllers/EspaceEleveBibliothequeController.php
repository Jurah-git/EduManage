<?php
namespace App\Http\Controllers;

use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EspaceEleveBibliothequeController extends Controller
{
    /**
     * Récupérer la fiche de l'élève connecté.
     */
    private function eleveConnecte(Request $request)
    {
        $user = $request->user();

        abort_if(
            ! $user || ! $user->ecole_id,
            403,
            'Aucun établissement associé à votre compte.'
        );

        $eleve = $user->eleve()
            ->where('ecole_id', $user->ecole_id)
            ->first();

        abort_if(
            ! $eleve,
            403,
            'Aucune fiche élève associée à votre compte.'
        );

        return $eleve;
    }

    /**
     * Vérifier qu'un livre appartient à l'établissement de l'élève.
     */
    private function verifierLivre(Livre $livre, $eleve): void
    {
        abort_unless(
            (int) $livre->ecole_id === (int) $eleve->ecole_id,
            404
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CATALOGUE DE LA BIBLIOTHÈQUE
    |--------------------------------------------------------------------------
    */

    public function catalogue(Request $request)
    {
        $eleve = $this->eleveConnecte($request);

        $ecoleId = (int) $eleve->ecole_id;

        $query = Livre::with([
            'categorie' => function ($categorieQuery) use ($ecoleId) {
                $categorieQuery->where('ecole_id', $ecoleId);
            },
        ])
            ->where('ecole_id', $ecoleId)
            ->where('actif', true);

        if ($request->filled('recherche')) {
            $recherche = trim($request->recherche);

            $query->where(function ($q) use ($recherche) {
                $q->where('titre', 'like', "%{$recherche}%")
                    ->orWhere('auteur', 'like', "%{$recherche}%")
                    ->orWhere('isbn', 'like', "%{$recherche}%")
                    ->orWhere('langue', 'like', "%{$recherche}%")
                    ->orWhere('matiere', 'like', "%{$recherche}%")
                    ->orWhere('niveau', 'like', "%{$recherche}%")
                    ->orWhere('type_ouvrage', 'like', "%{$recherche}%");
            });
        }

        foreach ([
            'langue',
            'matiere',
            'niveau',
            'type_ouvrage',
        ] as $champ) {
            if ($request->filled($champ)) {
                $query->where($champ, $request->input($champ));
            }
        }

        $livres = $query
            ->orderBy('titre')
            ->paginate(12)
            ->withQueryString();

        return view('espace-eleve.bibliotheque', compact('livres'));
    }

    /*
    |--------------------------------------------------------------------------
    | OUVRIR LE LECTEUR PDF
    |--------------------------------------------------------------------------
    */

    public function lecteur(Request $request, Livre $livre)
    {
        $eleve = $this->eleveConnecte($request);

        $this->verifierLivre($livre, $eleve);

        abort_unless(
            $livre->actif &&
            $livre->lecture_en_ligne &&
            filled($livre->fichier_pdf),
            404
        );

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($livre->fichier_pdf),
            404,
            'Le document PDF est momentanément indisponible.'
        );

        return view('espace-eleve.lecteur', compact('livre'));
    }

    /*
    |--------------------------------------------------------------------------
    | AFFICHER LE PDF
    |--------------------------------------------------------------------------
    */

    public function lire(Request $request, Livre $livre)
    {
        $eleve = $this->eleveConnecte($request);

        $this->verifierLivre($livre, $eleve);

        abort_unless(
            $livre->actif &&
            $livre->lecture_en_ligne &&
            filled($livre->fichier_pdf),
            404
        );

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($livre->fichier_pdf),
            404,
            'Le document PDF est momentanément indisponible.'
        );

        $chemin = $disk->path($livre->fichier_pdf);

        abort_unless(is_file($chemin), 404);

        return response()->file($chemin, [
            'Content-Type'           => 'application/pdf',
            'Content-Disposition'    => 'inline; filename="document.pdf"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control'          => 'private, no-store, no-cache, must-revalidate',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | MES EMPRUNTS
    |--------------------------------------------------------------------------
    */

    public function emprunts(Request $request)
    {
        $eleve = $this->eleveConnecte($request);

        $ecoleId = (int) $eleve->ecole_id;

        $emprunts = $eleve->emprunts()
            ->where('ecole_id', $ecoleId)
            ->with([
                'livre' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->latest()
            ->paginate(12);

        return view('espace-eleve.emprunts', compact(
            'eleve',
            'emprunts'
        ));
    }
}