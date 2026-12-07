<?php
namespace App\Http\Controllers;

use App\Models\Enseignant;
use App\Services\ImageStorageService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnseignantController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTE
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        abort_unless(auth()->user()->aPermission('enseignants.voir'), 403);

        $recherche = $request->input('recherche');

        $enseignants = Enseignant::query()
            ->when($recherche, function ($query, $recherche) {
                $query->where(function ($q) use ($recherche) {
                    $q->where('matricule', 'like', "%{$recherche}%")
                        ->orWhere('nom', 'like', "%{$recherche}%")
                        ->orWhere('prenom', 'like', "%{$recherche}%")
                        ->orWhere('specialite', 'like', "%{$recherche}%")
                        ->orWhere('telephone', 'like', "%{$recherche}%");
                });
            })
            ->orderBy('nom')
            ->orderBy('prenom')
            ->paginate(10)
            ->withQueryString();

        return view('enseignants.index', compact('enseignants', 'recherche'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE AJOUT
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        abort_unless(auth()->user()->aPermission('enseignants.creer'), 403);

        return view('enseignants.create');
    }

    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER
    |--------------------------------------------------------------------------
    */
    public function store(Request $request, ImageStorageService $imageStorage)
    {
        abort_unless(auth()->user()->aPermission('enseignants.creer'), 403);

        $validated = $request->validate([
            'nom'              => ['required', 'string', 'max:100'],
            'prenom'           => ['required', 'string', 'max:100'],
            'sexe'             => ['nullable', Rule::in(['Masculin', 'Féminin'])],
            'date_naissance'   => ['nullable', 'date', 'before_or_equal:today'],
            'telephone'        => ['nullable', 'string', 'max:30'],
            'email'            => ['nullable', 'email', 'max:255', 'unique:enseignants,email'],
            'adresse'          => ['nullable', 'string', 'max:2000'],
            'diplome'           => ['nullable', 'string', 'max:255'],
            'specialite'       => ['nullable', 'string', 'max:255'],
            'date_recrutement' => ['nullable', 'date', 'before_or_equal:today'],
            'statut'           => ['required', Rule::in(['actif', 'inactif'])],
            'photo'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nom.required'                     => 'Le nom est obligatoire.',
            'prenom.required'                  => 'Le prénom est obligatoire.',
            'date_naissance.before_or_equal'   => 'La date de naissance ne peut pas être dans le futur.',
            'date_recrutement.before_or_equal' => 'La date de recrutement ne peut pas être dans le futur.',
            'email.unique'                     => 'Cette adresse e-mail est déjà utilisée.',
            'photo.image'                      => 'Le fichier doit être une image.',
            'photo.max'                        => 'La photo ne doit pas dépasser 2 Mo.',
        ]);

        $photoPath = null;

        try {
            if ($request->hasFile('photo')) {
                $photoPath = $imageStorage->store(
                    $request->file('photo'),
                    'enseignants'
                );

                $validated['photo'] = $photoPath;
            }

            $enseignant = Enseignant::create($validated);

        } catch (\Throwable $e) {
            if ($photoPath) {
                $imageStorage->delete($photoPath);
            }

            throw $e;
        }

        return redirect()
            ->route('enseignants.show', $enseignant)
            ->with('success', 'Enseignant ajouté avec succès. Matricule : ' . $enseignant->matricule);
    }

    /*
    |--------------------------------------------------------------------------
    | CONSULTER UNE FICHE
    |--------------------------------------------------------------------------
    */
    public function show(Enseignant $enseignant)
    {
        abort_unless(auth()->user()->aPermission('enseignants.show'), 403);

        return view('enseignants.show', compact('enseignant'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE MODIFICATION
    |--------------------------------------------------------------------------
    */
    public function edit(Enseignant $enseignant)
    {
        abort_unless(auth()->user()->aPermission('enseignants.modifier'), 403);

        return view('enseignants.edit', compact('enseignant'));
    }

    /*
    |--------------------------------------------------------------------------
    | METTRE A JOUR
    |--------------------------------------------------------------------------
    */
    public function update(
        Request $request,
        Enseignant $enseignant,
        ImageStorageService $imageStorage
    ) {
        abort_unless(auth()->user()->aPermission('enseignants.modifier'), 403);

        $validated = $request->validate([
            'nom'              => ['required', 'string', 'max:100'],
            'prenom'           => ['required', 'string', 'max:100'],
            'sexe'             => ['nullable', Rule::in(['Masculin', 'Féminin'])],
            'date_naissance'   => ['nullable', 'date', 'before_or_equal:today'],
            'telephone'        => ['nullable', 'string', 'max:30'],
            'email'            => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('enseignants', 'email')->ignore($enseignant->id),
            ],
            'adresse'          => ['nullable', 'string', 'max:2000'],
            'diplome'           => ['nullable', 'string', 'max:255'],
            'specialite'       => ['nullable', 'string', 'max:255'],
            'date_recrutement' => ['nullable', 'date', 'before_or_equal:today'],
            'statut'           => ['required', Rule::in(['actif', 'inactif'])],
            'photo'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($validated['matricule']);

        $anciennePhoto = $enseignant->photo;
        $nouvellePhoto = null;

        try {
            if ($request->hasFile('photo')) {
                $nouvellePhoto = $imageStorage->store(
                    $request->file('photo'),
                    'enseignants'
                );

                $validated['photo'] = $nouvellePhoto;
            }

            $enseignant->update($validated);

        } catch (\Throwable $e) {
            if ($nouvellePhoto) {
                $imageStorage->delete($nouvellePhoto);
            }

            throw $e;
        }

        // Supprimer l'ancienne photo uniquement après la mise à jour réussie.
        if ($nouvellePhoto && $anciennePhoto) {
            $imageStorage->delete($anciennePhoto);
        }

        return redirect()
            ->route('enseignants.show', $enseignant)
            ->with('success', 'Fiche de l’enseignant modifiée avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPRIMER
    |--------------------------------------------------------------------------
    */
    public function destroy(
        Enseignant $enseignant,
        ImageStorageService $imageStorage
    ) {
        abort_unless(auth()->user()->aPermission('enseignants.supprimer'), 403);

        $anciennePhoto = $enseignant->photo;

        $enseignant->delete();

        if ($anciennePhoto) {
            $imageStorage->delete($anciennePhoto);
        }

        return redirect()
            ->route('enseignants.index')
            ->with('success', 'Enseignant supprimé avec succès.');
    }
}