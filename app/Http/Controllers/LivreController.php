<?php
namespace App\Http\Controllers;

use App\Models\CategorieLivre;
use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LivreController extends Controller
{

    private function verifierPermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->aPermission('bibliotheque.' . $permission),
            403,
            'Vous n’avez pas l’autorisation d’effectuer cette action.'
        );
    }
    public function index(Request $request)
    {
        $query = Livre::with('categorie');

        if ($request->filled('recherche')) {
            $recherche = trim($request->recherche);

            $query->where(function ($q) use ($recherche) {
                $q->where('titre', 'like', "%{$recherche}%")
                    ->orWhere('auteur', 'like', "%{$recherche}%")
                    ->orWhere('isbn', 'like', "%{$recherche}%")
                    ->orWhere('langue', 'like', "%{$recherche}%")
                    ->orWhere('matiere', 'like', "%{$recherche}%");
            });
        }

        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }

        if ($request->filled('langue')) {
            $query->where('langue', $request->langue);
        }

        if ($request->filled('matiere')) {
            $query->where('matiere', $request->matiere);
        }

        if ($request->filled('niveau')) {
            $query->where('niveau', $request->niveau);
        }

        if ($request->filled('type_ouvrage')) {
            $query->where('type_ouvrage', $request->type_ouvrage);
        }

        if ($request->filled('statut')) {
            $query->where('actif', $request->statut === 'actif');
        }

        $livres = $query->latest()->paginate(12)->withQueryString();

        $categories = CategorieLivre::where('actif', true)
            ->orderBy('nom')
            ->get();

        return view('livres.index', compact('livres', 'categories'));
    }

    public function create()
    {
        $categories = CategorieLivre::where('actif', true)
            ->orderBy('nom')
            ->get();

        return view('livres.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'categorie_id'      => ['nullable', 'exists:categories_livres,id'],
            'titre'             => ['required', 'string', 'max:255'],
            'auteur'            => ['required', 'string', 'max:255'],
            'langue'            => ['nullable', 'string', 'max:50'],
            'matiere'           => ['nullable', 'string', 'max:100'],
            'niveau'            => ['nullable', 'string', 'max:50'],
            'type_ouvrage'      => ['nullable', 'string', 'max:50'],
            'isbn'              => ['nullable', 'string', 'max:30', 'unique:livres,isbn'],
            'editeur'           => ['nullable', 'string', 'max:150'],
            'annee_publication' => [
                'nullable',
                'integer',
                'min:1000',
                'max:' . (date('Y') + 1),
            ],
            'description'       => ['nullable', 'string'],
            'emplacement'       => ['nullable', 'string', 'max:100'],
            'quantite_totale'   => ['required', 'integer', 'min:0'],
            'fichier_pdf'       => ['nullable', 'file', 'mimes:pdf', 'max:51200'],
            'nombre_pages'      => ['nullable', 'integer', 'min:1'],
            'lecture_en_ligne'  => ['nullable', 'boolean'],
        ]);

        $fichier = $data['fichier_pdf'] ?? null;
        unset($data['fichier_pdf']);

        if ($request->boolean('lecture_en_ligne') && ! $fichier) {
            throw ValidationException::withMessages([
                'fichier_pdf' => 'Ajoutez un fichier PDF pour activer la lecture en ligne.',
            ]);
        }

        $cheminPdf = null;

        if ($fichier) {
            $cheminPdf = $fichier->store('bibliotheque/pdf', 'local');

            if (! $cheminPdf) {
                throw ValidationException::withMessages([
                    'fichier_pdf' => 'Le fichier PDF n’a pas pu être enregistré.',
                ]);
            }
        }

        $data['fichier_pdf']         = $cheminPdf;
        $data['lecture_en_ligne']    = $request->boolean('lecture_en_ligne');
        $data['isbn']                = $data['isbn'] ?: null;
        $data['quantite_disponible'] = $data['quantite_totale'];
        $data['actif']               = true;

        try {
            Livre::create($data);
        } catch (\Throwable $e) {
            if ($cheminPdf) {
                Storage::disk('local')->delete($cheminPdf);
            }

            throw $e;
        }

        return redirect()->route('livres.index')
            ->with('success', 'Livre ajouté avec succès.');
    }

    public function show(Livre $livre)
    {
        $livre->load('categorie');

        $emprunts = $livre->emprunts()
            ->with('eleve')
            ->latest()
            ->paginate(10);

        return view('livres.show', compact('livre', 'emprunts'));
    }

    public function edit(Livre $livre)
    {
        $categories = CategorieLivre::where('actif', true)
            ->orderBy('nom')
            ->get();

        return view('livres.edit', compact('livre', 'categories'));
    }

    public function update(Request $request, Livre $livre)
    {
        $data = $request->validate([
            'categorie_id'      => ['nullable', 'exists:categories_livres,id'],
            'titre'             => ['required', 'string', 'max:255'],
            'auteur'            => ['required', 'string', 'max:255'],
            'langue'            => ['nullable', 'string', 'max:50'],
            'matiere'           => ['nullable', 'string', 'max:100'],
            'niveau'            => ['nullable', 'string', 'max:50'],
            'type_ouvrage'      => ['nullable', 'string', 'max:50'],
            'isbn'              => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('livres', 'isbn')->ignore($livre->id),
            ],
            'editeur'           => ['nullable', 'string', 'max:150'],
            'annee_publication' => [
                'nullable',
                'integer',
                'min:1000',
                'max:' . (date('Y') + 1),
            ],
            'description'       => ['nullable', 'string'],
            'emplacement'       => ['nullable', 'string', 'max:100'],
            'quantite_totale'   => ['required', 'integer', 'min:0'],
            'actif'             => ['nullable', 'boolean'],
            'fichier_pdf'       => ['nullable', 'file', 'mimes:pdf', 'max:51200'],
            'nombre_pages'      => ['nullable', 'integer', 'min:1'],
            'lecture_en_ligne'  => ['nullable', 'boolean'],
        ]);

        $fichier = $data['fichier_pdf'] ?? null;
        unset($data['fichier_pdf']);

        $lectureEnLigne = $request->boolean('lecture_en_ligne');

        if ($lectureEnLigne && ! $fichier && ! $livre->fichier_pdf) {
            throw ValidationException::withMessages([
                'fichier_pdf' => 'Ajoutez un fichier PDF pour activer la lecture en ligne.',
            ]);
        }

        $ancienPdf  = $livre->fichier_pdf;
        $nouveauPdf = null;

        if ($fichier) {
            $nouveauPdf = $fichier->store('bibliotheque/pdf', 'local');

            if (! $nouveauPdf) {
                throw ValidationException::withMessages([
                    'fichier_pdf' => 'Le nouveau fichier PDF n’a pas pu être enregistré.',
                ]);
            }
        }

        $data['fichier_pdf']      = $nouveauPdf ?: $ancienPdf;
        $data['lecture_en_ligne'] = $lectureEnLigne;
        $data['isbn']             = $data['isbn'] ?: null;

        try {
            DB::transaction(function () use ($livre, &$data) {
                $livreVerrouille = Livre::whereKey($livre->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $empruntsEnCours = $livreVerrouille->emprunts()
                    ->where('statut', 'en_cours')
                    ->count();

                if ($data['quantite_totale'] < $empruntsEnCours) {
                    throw ValidationException::withMessages([
                        'quantite_totale' =>
                        'La quantité totale ne peut pas être inférieure au nombre de livres actuellement empruntés (' .
                        $empruntsEnCours . ').',
                    ]);
                }

                $data['quantite_disponible'] =
                    $data['quantite_totale'] - $empruntsEnCours;

                $data['actif'] = $data['actif'] ?? false;

                $livreVerrouille->update($data);
            });
        } catch (\Throwable $e) {
            if ($nouveauPdf) {
                Storage::disk('local')->delete($nouveauPdf);
            }

            throw $e;
        }

        if ($nouveauPdf && $ancienPdf && $ancienPdf !== $nouveauPdf) {
            Storage::disk('local')->delete($ancienPdf);
        }

        return redirect()->route('livres.index')
            ->with('success', 'Livre modifié avec succès.');
    }

    public function destroy(Livre $livre)
    {
        if ($livre->emprunts()->exists()) {
            return back()->with(
                'error',
                'Ce livre possède un historique d’emprunts. Sa suppression est impossible.'
            );
        }

        $cheminPdf = $livre->fichier_pdf;

        $livre->delete();

        if ($cheminPdf) {
            Storage::disk('local')->delete($cheminPdf);
        }

        return redirect()->route('livres.index')
            ->with('success', 'Livre supprimé avec succès.');
    }
}