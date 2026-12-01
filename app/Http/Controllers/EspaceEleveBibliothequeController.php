<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EspaceEleveBibliothequeController extends Controller
{
    private function eleveConnecte(Request $request)
    {
        $eleve = $request->user()->eleve()->first();

        abort_if(
            ! $eleve,
            403,
            'Aucune fiche élève associée à votre compte.'
        );

        return $eleve;
    }

    public function catalogue(Request $request)
    {
        $this->eleveConnecte($request);

        $query = Livre::with('categorie')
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

        foreach (['langue', 'matiere', 'niveau', 'type_ouvrage'] as $champ) {
            if ($request->filled($champ)) {
                $query->where($champ, $request->input($champ));
            }
        }

        $livres = $query->orderBy('titre')
            ->paginate(12)
            ->withQueryString();

        return view('espace-eleve.bibliotheque', compact('livres'));
    }

    public function lecteur(Request $request, Livre $livre)
    {
        // Vérifier que le compte possède une fiche élève.
        $this->eleveConnecte($request);

        // Vérifier que le livre est autorisé à la lecture.
        abort_unless(
            $livre->actif &&
            $livre->lecture_en_ligne &&
            filled($livre->fichier_pdf),
            404
        );

        // Vérifier la présence du document dans le stockage privé.
        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($livre->fichier_pdf),
            404,
            'Le document PDF est momentanément indisponible.'
        );

        return view('espace-eleve.lecteur', compact('livre'));
    }
    public function lire(Request $request, Livre $livre)
    {
        // Vérifier que le compte connecté possède une fiche élève.
        $this->eleveConnecte($request);

        // Ne jamais révéler l'existence d'un document non autorisé.
        abort_unless(
            $livre->actif &&
            $livre->lecture_en_ligne &&
            filled($livre->fichier_pdf),
            404
        );

        $disk = Storage::disk('local');

        // Le PDF doit réellement exister dans le stockage privé.
        abort_unless(
            $disk->exists($livre->fichier_pdf),
            404,
            'Le document PDF est momentanément indisponible.'
        );

        $chemin = $disk->path($livre->fichier_pdf);

        abort_unless(is_file($chemin), 404);

        return response()->file($chemin, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="document.pdf"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
        ]);
    }
    public function emprunts(Request $request)
    {
        $eleve = $this->eleveConnecte($request);

        $emprunts = $eleve->emprunts()
            ->with('livre')
            ->latest()
            ->paginate(12);

        return view('espace-eleve.emprunts', compact(
            'eleve',
            'emprunts'
        ));
    }
}