<?php
namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Eleve;
use App\Services\ImageStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EleveController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ÉTABLISSEMENT CONNECTÉ
    |--------------------------------------------------------------------------
    */

    private function ecoleId(): int
    {
        $user = auth()->user();

        if (! $user || ! $user->ecole_id) {
            abort(403, 'Aucun établissement associé à votre compte.');
        }

        return (int) $user->ecole_id;
    }

    /*
    |--------------------------------------------------------------------------
    | VÉRIFIER L'APPARTENANCE D'UN ÉLÈVE
    |--------------------------------------------------------------------------
    */

    private function verifierEleve(Eleve $eleve): void
    {
        abort_unless(
            (int) $eleve->ecole_id === $this->ecoleId(),
            404
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LISTE DES ÉLÈVES
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user    = auth()->user();
        $ecoleId = $this->ecoleId();

        // PORTAIL PARENT : uniquement ses propres enfants.
        if ($this->estParent()) {
            $parent = $user->parentEleve()->first();

            if (! $parent || (int) $parent->ecole_id !== $ecoleId) {
                abort(403, 'Aucun dossier parent associé à ce compte.');
            }

            $query = $parent->eleves()
                ->where('eleves.ecole_id', $ecoleId)
                ->with('classe');

            $this->appliquerFiltres($query, $request);

            $eleves = $query->get();

            $classes = Classe::where('ecole_id', $ecoleId)
                ->whereIn(
                    'id',
                    $eleves->pluck('classe_id')->filter()->unique()
                )
                ->get();

            return view('eleves.index', compact('eleves', 'classes'));
        }

        $this->verifierPermission('eleves.voir');

        $query = Eleve::where('ecole_id', $ecoleId)
            ->with('classe');

        $this->appliquerFiltres($query, $request);

        $eleves = $query->get();

        $classes = Classe::where('ecole_id', $ecoleId)->get();

        return view('eleves.index', compact('eleves', 'classes'));
    }

    /*
    |--------------------------------------------------------------------------
    | FILTRES ET TRI
    |--------------------------------------------------------------------------
    */

    private function appliquerFiltres($query, Request $request): void
    {
        if ($request->filled('nom')) {
            $query->where('nom', 'like', '%' . $request->nom . '%');
        }

        if ($request->filled('prenom')) {
            $query->where('prenom', 'like', '%' . $request->prenom . '%');
        }

        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        if ($request->filled('numero_classe')) {
            $query->where('numero_classe', $request->numero_classe);
        }

        switch ($request->sort ?? 'nom_asc') {
            case 'nom_desc':
                $query->orderBy('nom', 'desc');
                break;

            case 'prenom_asc':
                $query->orderBy('prenom', 'asc');
                break;

            case 'prenom_desc':
                $query->orderBy('prenom', 'desc');
                break;

            case 'numero_asc':
                $query->orderBy('numero_classe', 'asc');
                break;

            case 'numero_desc':
                $query->orderBy('numero_classe', 'desc');
                break;

            default:
                $query->orderBy('nom', 'asc');
                break;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE CRÉATION
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $this->interdireParent();
        $this->verifierPermission('eleves.creer');

        $ecoleId = $this->ecoleId();

        $classes = Classe::where('ecole_id', $ecoleId)->get();

        return view('eleves.create', compact('classes'));
    }

    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER UN ÉLÈVE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->interdireParent();
        $this->verifierPermission('eleves.creer');

        $ecoleId = $this->ecoleId();

        $request->validate([
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'classe_id' => [
                'required',
                Rule::exists('classes', 'id')
                    ->where(fn($query) => $query->where('ecole_id', $ecoleId)),
            ],
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imageStorage = app(ImageStorageService::class);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $imageStorage->store(
                $request->file('photo'),
                'eleves'
            );
        }

        try {
            DB::transaction(function () use ($request, $photoPath, $ecoleId) {

                // Identifiant global pour éviter les matricules identiques
                // entre plusieurs établissements.
                $nextId = ((int) Eleve::max('id')) + 1;

                $matricule = 'ELV-' . date('Y') . '-' .
                str_pad($nextId, 4, '0', STR_PAD_LEFT);

                // Numérotation indépendante pour chaque établissement.
                $lastNumero = Eleve::where('ecole_id', $ecoleId)
                    ->where('classe_id', $request->classe_id)
                    ->max('numero_classe');

                $numeroClasse = $lastNumero ? $lastNumero + 1 : 1;

                Eleve::create([
                    'ecole_id'       => $ecoleId,
                    'nom'            => $request->nom,
                    'prenom'         => $request->prenom,
                    'matricule'      => $matricule,
                    'sexe'           => $request->sexe,
                    'date_naissance' => $request->date_naissance,
                    'classe_id'      => $request->classe_id,
                    'numero_classe'  => $numeroClasse,
                    'photo'          => $photoPath,
                ]);
            });

        } catch (\Throwable $e) {
            if ($photoPath) {
                $imageStorage->delete($photoPath);
            }

            throw $e;
        }

        return redirect()
            ->route('eleves.index')
            ->with('success', 'Élève ajouté avec succès');
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE MODIFICATION
    |--------------------------------------------------------------------------
    */

    public function edit(Eleve $eleve)
    {
        $this->interdireParent();
        $this->verifierPermission('eleves.modifier');
        $this->verifierEleve($eleve);

        $ecoleId = $this->ecoleId();

        $classes = Classe::where('ecole_id', $ecoleId)->get();

        return view('eleves.edit', compact('eleve', 'classes'));
    }

    /*
    |--------------------------------------------------------------------------
    | MODIFIER UN ÉLÈVE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Eleve $eleve)
    {
        $this->interdireParent();
        $this->verifierPermission('eleves.modifier');
        $this->verifierEleve($eleve);

        $ecoleId = $this->ecoleId();

        $request->validate([
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'classe_id' => [
                'required',
                Rule::exists('classes', 'id')
                    ->where(fn($query) => $query->where('ecole_id', $ecoleId)),
            ],
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imageStorage = app(ImageStorageService::class);

        $anciennePhoto = $eleve->photo;
        $nouvellePhoto = null;
        $photoPath     = $anciennePhoto;

        if ($request->hasFile('photo')) {
            $nouvellePhoto = $imageStorage->store(
                $request->file('photo'),
                'eleves'
            );

            $photoPath = $nouvellePhoto;
        }

        try {
            DB::transaction(function () use (
                $request,
                $eleve,
                $photoPath,
                $ecoleId
            ) {
                $ancienneClasse = $eleve->classe_id;

                if ($ancienneClasse != $request->classe_id) {

                    // Réorganiser uniquement les élèves de cette école.
                    $anciens = Eleve::where('ecole_id', $ecoleId)
                        ->where('classe_id', $ancienneClasse)
                        ->where('id', '!=', $eleve->id)
                        ->orderBy('numero_classe')
                        ->get();

                    foreach ($anciens as $index => $e) {
                        $e->update([
                            'numero_classe' => $index + 1,
                        ]);
                    }

                    $lastNumero = Eleve::where('ecole_id', $ecoleId)
                        ->where('classe_id', $request->classe_id)
                        ->max('numero_classe');

                    $nouveauNumero = $lastNumero ? $lastNumero + 1 : 1;

                } else {
                    $nouveauNumero = $eleve->numero_classe;
                }

                $eleve->update([
                    'nom'            => $request->nom,
                    'prenom'         => $request->prenom,
                    'sexe'           => $request->sexe,
                    'date_naissance' => $request->date_naissance,
                    'classe_id'      => $request->classe_id,
                    'numero_classe'  => $nouveauNumero,
                    'photo'          => $photoPath,
                ]);
            });

        } catch (\Throwable $e) {
            if ($nouvellePhoto) {
                $imageStorage->delete($nouvellePhoto);
            }

            throw $e;
        }

        if ($nouvellePhoto && $anciennePhoto) {
            $imageStorage->delete($anciennePhoto);
        }

        return redirect()
            ->route('eleves.index')
            ->with('success', 'Élève modifié');
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPRIMER UN ÉLÈVE
    |--------------------------------------------------------------------------
    */

    public function destroy(Eleve $eleve)
    {
        $this->interdireParent();
        $this->verifierPermission('eleves.supprimer');
        $this->verifierEleve($eleve);

        $imageStorage = app(ImageStorageService::class);

        $ecoleId       = $this->ecoleId();
        $classeId      = $eleve->classe_id;
        $anciennePhoto = $eleve->photo;

        DB::transaction(function () use ($eleve, $classeId, $ecoleId) {

            $eleve->delete();

            $eleves = Eleve::where('ecole_id', $ecoleId)
                ->where('classe_id', $classeId)
                ->orderBy('numero_classe')
                ->get();

            foreach ($eleves as $index => $e) {
                $e->update([
                    'numero_classe' => $index + 1,
                ]);
            }
        });

        if ($anciennePhoto) {
            $imageStorage->delete($anciennePhoto);
        }

        return back()->with('success', 'Élève supprimé');
    }

    /*
    |--------------------------------------------------------------------------
    | AFFICHER UNE FICHE ÉLÈVE
    |--------------------------------------------------------------------------
    */

    public function show(Eleve $eleve)
    {
        $this->verifierEleve($eleve);

        if ($this->estParent()) {

            $parent = auth()->user()->parentEleve()->first();

            if (! $parent || (int) $parent->ecole_id !== $this->ecoleId()) {
                abort(403, 'Aucun dossier parent associé à ce compte.');
            }

            $autorise = $parent->eleves()
                ->where('eleves.ecole_id', $this->ecoleId())
                ->where('eleves.id', $eleve->id)
                ->exists();

            if (! $autorise) {
                abort(403, 'Vous ne pouvez pas consulter cet élève.');
            }

        } else {
            $this->verifierPermission('eleves.voir');
        }

        $eleve->load('classe');

        return view('eleves.show', compact('eleve'));
    }

    /*
    |--------------------------------------------------------------------------
    | IDENTIFIER LE RÔLE PARENT
    |--------------------------------------------------------------------------
    */

    private function estParent(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        if (
            (int) $user->id === 1 ||
            $user->hasRole('Administrateur')
        ) {
            return false;
        }

        return $user->hasRole('Parent');
    }

    /*
    |--------------------------------------------------------------------------
    | INTERDIRE LES OPÉRATIONS D'ÉCRITURE AUX PARENTS
    |--------------------------------------------------------------------------
    */

    private function interdireParent(): void
    {
        if ($this->estParent()) {
            abort(
                403,
                'Les parents ne peuvent pas modifier les dossiers des élèves.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | VÉRIFICATION DES PERMISSIONS
    |--------------------------------------------------------------------------
    */

    private function verifierPermission(string $permission): void
    {
        $user = auth()->user();

        if (! $user || ! $user->aPermission($permission)) {
            abort(
                403,
                'Vous n’avez pas la permission nécessaire pour cette action.'
            );
        }
    }
}