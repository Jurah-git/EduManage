<?php
namespace App\Http\Controllers;

use App\Models\ActiviteParascolaire;
use App\Models\AnneeScolaire;
use App\Models\EcoleSetting;
use App\Models\Eleve;
use App\Models\EleveFrais;
use App\Models\InscriptionActivite;
use App\Models\ParentEleve;
use App\Models\TarifFrais;
use App\Models\TypeFrais;
use App\Models\User;
use App\Services\ImageStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class ConfigController extends Controller
{

    private function verifierPermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->aPermission($permission),
            403,
            'Vous n’avez pas la permission d’effectuer cette action.'
        );
    }

    /**
     * Supprime une photo utilisateur du stockage correspondant.
     * Compatible avec les anciennes photos locales et les nouvelles photos B2.
     */
    private function supprimerPhotoUtilisateur(?string $photo): void
    {
        if (empty($photo)) {
            return;
        }

        try {
            if (str_starts_with($photo, 'b2:')) {
                Storage::disk('b2')->delete(substr($photo, 3));
            } else {
                Storage::disk('public')->delete($photo);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FORM AJOUT USER
    |--------------------------------------------------------------------------
    */

    public function usersCreate()
    {
        $parents = ParentEleve::whereNull('user_id')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $eleves = Eleve::whereNull('user_id')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('config.users_create', compact(
            'parents',
            'eleves',
            'roles'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | LISTE USERS
    |--------------------------------------------------------------------------
    */

    public function usersList()
    {
        $users = User::latest()->get();

        return view('config.users_list', compact('users'));
    }

    /*
    |--------------------------------------------------------------------------
    | AFFICHER LES DETAILS D'UN UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public function usersShow(User $user)
    {
        return view('config.users_show', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE USER
    |--------------------------------------------------------------------------
    */

    public function usersStore(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|string|min:8',

            'role'           => [
                'required',
                Rule::exists('roles', 'name')
                    ->where('guard_name', 'web'),
            ],

            'parent_id'      => [
                'nullable',
                'required_if:role,Parent',
                'integer',
                Rule::exists('parents', 'id')->whereNull('user_id'),
            ],

            'eleve_id'       => [
                'nullable',
                'required_if:role,eleve',
                'integer',
                Rule::exists('eleves', 'id')->whereNull('user_id'),
            ],

            'photo'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'telephone'      => 'nullable|string|max:50',
            'sexe'           => 'nullable|in:Masculin,Féminin',
            'date_naissance' => 'nullable|date',
            'adresse'        => 'nullable|string|max:1000',
            'fonction'       => 'nullable|string|max:255',
            'statut'         => 'required|boolean',
        ]);

        $photo = null;

        if ($request->hasFile('photo')) {
            $chemin = $request->file('photo')->store('users', 'b2');

            if (! $chemin) {
                throw new \RuntimeException('Impossible d’enregistrer la photo sur Backblaze B2.');
            }

            $photo = 'b2:' . $chemin;
        }

        try {
            DB::transaction(function () use ($data, $photo) {

                /*
            |--------------------------------------------------------------------------
            | VERIFICATION ET VERROUILLAGE DE LA FICHE ELEVE
            |--------------------------------------------------------------------------
            */

                $eleve = null;

                if ($data['role'] === 'eleve') {
                    $eleve = Eleve::whereKey($data['eleve_id'])
                        ->whereNull('user_id')
                        ->lockForUpdate()
                        ->first();

                    if (! $eleve) {
                        throw ValidationException::withMessages([
                            'eleve_id' => 'Cet élève possède déjà un compte utilisateur.',
                        ]);
                    }
                }

                /*
            |--------------------------------------------------------------------------
            | CREATION DU COMPTE
            |--------------------------------------------------------------------------
            */

                $nomUtilisateur = $data['name'];

                // Pour un compte élève, reprendre le nom de sa fiche scolaire.
                if ($eleve) {
                    $nomUtilisateur = trim(
                        ($eleve->nom ?? '') . ' ' . ($eleve->prenom ?? '')
                    );

                    if ($nomUtilisateur === '') {
                        $nomUtilisateur = $data['name'];
                    }
                }

                $user = User::create([
                    'name'           => $nomUtilisateur,
                    'email'          => $data['email'],
                    'password'       => Hash::make($data['password']),
                    'photo'          => $photo,
                    'telephone'      => $data['telephone'] ?? null,
                    'sexe'           => $data['sexe'] ?? null,
                    'date_naissance' => $data['date_naissance'] ?? null,
                    'adresse'        => $data['adresse'] ?? null,
                    'fonction'       => $data['fonction'] ?? null,
                    'statut'         => $data['statut'],
                ]);

                /*
            |--------------------------------------------------------------------------
            | ATTRIBUTION DU ROLE
            |--------------------------------------------------------------------------
            */

                $user->assignRole($data['role']);

                /*
            |--------------------------------------------------------------------------
            | ASSOCIATION DE LA FICHE PARENT
            |--------------------------------------------------------------------------
            */

                if ($data['role'] === 'Parent') {

                    $parent = ParentEleve::whereKey($data['parent_id'])
                        ->whereNull('user_id')
                        ->lockForUpdate()
                        ->first();

                    if (! $parent) {
                        throw ValidationException::withMessages([
                            'parent_id' => 'Cette fiche parent possède déjà un compte utilisateur.',
                        ]);
                    }

                    $parent->user_id = $user->id;
                    $parent->save();
                }

                /*
            |--------------------------------------------------------------------------
            | ASSOCIATION DE LA FICHE ELEVE
            |--------------------------------------------------------------------------
            */

                if ($data['role'] === 'eleve') {

                    $eleve->user_id = $user->id;
                    $eleve->save();
                }
            });

        } catch (\Throwable $e) {

            if ($photo) {
                $this->supprimerPhotoUtilisateur($photo);
            }

            throw $e;
        }

        return redirect()
            ->route('config.users.list')
            ->with('success', 'Utilisateur ajouté avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE MODIFICATION UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public function usersEdit(User $user)
    {
        return view('config.users_edit', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | MODIFICATION UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public function usersUpdate(Request $request, User $user)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email,' . $user->id,

            'photo'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'telephone'      => 'nullable|string|max:50',
            'sexe'           => 'nullable|in:Masculin,Féminin',
            'date_naissance' => 'nullable|date',
            'adresse'        => 'nullable|string|max:1000',
            'fonction'       => 'nullable|string|max:255',
            'statut'         => 'required|boolean',

            'password'       => 'nullable|string|min:8|confirmed',
        ]);

        $anciennePhoto = $user->photo;
        $nouvellePhoto = null;

        $user->name           = $request->name;
        $user->email          = $request->email;
        $user->telephone      = $request->telephone;
        $user->sexe           = $request->sexe;
        $user->date_naissance = $request->date_naissance;
        $user->adresse        = $request->adresse;
        $user->fonction       = $request->fonction;
        $user->statut         = $request->statut;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Enregistrer la nouvelle photo sur Backblaze B2
        if ($request->hasFile('photo')) {
            $chemin = $request->file('photo')->store('users', 'b2');

            if (! $chemin) {
                throw new \RuntimeException(
                    'Impossible d’enregistrer la photo sur Backblaze B2.'
                );
            }

            $nouvellePhoto = 'b2:' . $chemin;
            $user->photo   = $nouvellePhoto;
        }

        try {
            $user->save();
        } catch (\Throwable $e) {
            // Si la sauvegarde échoue, supprimer uniquement la nouvelle photo.
            if ($nouvellePhoto) {
                $this->supprimerPhotoUtilisateur($nouvellePhoto);
            }

            throw $e;
        }

        // Supprimer l'ancienne photo seulement après la sauvegarde réussie.
        if ($nouvellePhoto && $anciennePhoto) {
            $this->supprimerPhotoUtilisateur($anciennePhoto);
        }

        return redirect()
            ->route('config.users.edit', $user)
            ->with('success', 'Modifications enregistrées avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE USER
    |--------------------------------------------------------------------------
    */

    public function usersDelete(User $user)
    {
        if ((int) $user->id === 1) {
            return back()->with(
                'error',
                'Le compte administrateur principal ne peut pas être supprimé.'
            );
        }

        if ((int) $user->id === (int) auth()->id()) {
            return back()->with(
                'error',
                'Vous ne pouvez pas supprimer votre propre compte.'
            );
        }

        $user->delete();

        return back()->with(
            'success',
            'Le compte utilisateur a été supprimé avec succès. Son historique est conservé.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION DU POINTAGE
    |--------------------------------------------------------------------------
    */

    public function pointage()
    {
        abort_unless(auth()->user()?->aPermission('pointage.voir'), 403);

        $setting = EcoleSetting::first();

        $valeursParDefaut = [
            'ouverture_portail'   => '07:15',
            'debut_matin'         => '07:30',
            'fin_matin'           => '12:00',
            'debut_apres_midi'    => '14:00',
            'fin_apres_midi'      => '17:00',
            'jours_cours'         => ['lun', 'mar', 'mer', 'jeu', 'ven'],
            'tolerance_retard'    => 10,
            'seuil_absence'       => 30,
            'mode_pointage'       => 'qr_badge',
            'jours_justification' => 3,
            'alerter_parents'     => true,
            'inclure_bulletin'    => true,
        ];

        $config = (object) array_merge(
            $valeursParDefaut,
            $setting?->pointage_config ?? []
        );

        return view('config.pointage', compact('config'));
    }

    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER LA CONFIGURATION DU POINTAGE
    |--------------------------------------------------------------------------
    */

    public function updatePointage(Request $request)
    {
        if (! auth()->user()?->aPermission('pointage.modifier')) {
            return back()->with(
                'error',
                'Vous n’êtes pas autorisé à modifier la configuration du pointage.'
            );
        }

        $data = $request->validate([
            'ouverture_portail'   => 'required|date_format:H:i',
            'debut_matin'         => 'required|date_format:H:i',
            'fin_matin'           => 'required|date_format:H:i',
            'debut_apres_midi'    => 'required|date_format:H:i',
            'fin_apres_midi'      => 'required|date_format:H:i',

            'jours_cours'         => 'required|array|min:1',
            'jours_cours.*'       => 'required|in:lun,mar,mer,jeu,ven,sam',

            'tolerance_retard'    => 'required|integer|min:0|max:60',
            'seuil_absence'       => 'required|integer|min:5|max:240',

            'mode_pointage'       => 'required|in:qr_badge,appel_manuel,biometrie',

            'jours_justification' => 'nullable|integer|min:0|max:30',
        ]);

        $data['alerter_parents']  = $request->boolean('alerter_parents');
        $data['inclure_bulletin'] = $request->boolean('inclure_bulletin');

        $data['jours_justification'] ??= 3;

        $setting = EcoleSetting::first() ?? new EcoleSetting();

        $setting->pointage_config = $data;
        $setting->save();

        return redirect()
            ->route('config.pointage')
            ->with('success', 'Configuration du pointage enregistrée avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION DES MODES DE PAIEMENT
    |--------------------------------------------------------------------------
    */

    public function modePaiement()
    {
        $setting = EcoleSetting::first();

        $modesParDefaut = [
            'especes'      => [
                'nom'         => 'Espèces',
                'description' => 'Paiement directement à la caisse.',
                'actif'       => true,
                'details'     => '',
            ],
            'mvola'        => [
                'nom'         => 'MVola',
                'description' => 'Paiement par transfert MVola.',
                'actif'       => false,
                'details'     => '',
            ],
            'orange_money' => [
                'nom'         => 'Orange Money',
                'description' => 'Paiement par transfert Orange Money.',
                'actif'       => false,
                'details'     => '',
            ],
            'airtel_money' => [
                'nom'         => 'Airtel Money',
                'description' => 'Paiement par transfert Airtel Money.',
                'actif'       => false,
                'details'     => '',
            ],
            'virement'     => [
                'nom'         => 'Virement bancaire',
                'description' => 'Paiement par virement bancaire.',
                'actif'       => false,
                'details'     => '',
            ],
            'cheque'       => [
                'nom'         => 'Chèque',
                'description' => 'Paiement par chèque.',
                'actif'       => false,
                'details'     => '',
            ],
        ];

        $modes = array_replace_recursive(
            $modesParDefaut,
            $setting?->modes_paiement_config ?? []
        );

        return view('config.mode_paiement', compact('modes'));
    }

    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER LES MODES DE PAIEMENT
    |--------------------------------------------------------------------------
    */

    public function updateModePaiement(Request $request)
    {
        $request->validate([
            'modes'           => 'required|array',
            'modes.*.actif'   => 'nullable|boolean',
            'modes.*.details' => 'nullable|string|max:255',
        ]);

        $modesParDefaut = [
            'especes'      => [
                'nom'         => 'Espèces',
                'description' => 'Paiement directement à la caisse.',
                'actif'       => true,
                'details'     => '',
            ],
            'mvola'        => [
                'nom'         => 'MVola',
                'description' => 'Paiement par transfert MVola.',
                'actif'       => false,
                'details'     => '',
            ],
            'orange_money' => [
                'nom'         => 'Orange Money',
                'description' => 'Paiement par transfert Orange Money.',
                'actif'       => false,
                'details'     => '',
            ],
            'airtel_money' => [
                'nom'         => 'Airtel Money',
                'description' => 'Paiement par transfert Airtel Money.',
                'actif'       => false,
                'details'     => '',
            ],
            'virement'     => [
                'nom'         => 'Virement bancaire',
                'description' => 'Paiement par virement bancaire.',
                'actif'       => false,
                'details'     => '',
            ],
            'cheque'       => [
                'nom'         => 'Chèque',
                'description' => 'Paiement par chèque.',
                'actif'       => false,
                'details'     => '',
            ],
        ];

        $setting = EcoleSetting::firstOrCreate([]);

        $modes = array_replace_recursive(
            $modesParDefaut,
            $setting->modes_paiement_config ?? []
        );

        foreach ($modes as $key => &$mode) {

            $mode['actif'] = (bool) (
                $request->input("modes.$key.actif", false)
            );

            $mode['details'] = $request->input(
                "modes.$key.details",
                ''
            );
        }

        unset($mode);

        $setting->modes_paiement_config = $modes;
        $setting->save();

        return redirect()
            ->route('config.mode.paiement')
            ->with('success', 'Les modes de paiement ont été enregistrés avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVITÉS PARASCOLAIRES
    |--------------------------------------------------------------------------
    */
    public function parascolaires()
    {

        $this->verifierPermission('parascolaires.voir');
        $activites = ActiviteParascolaire::latest()->get();

        $eleves = Eleve::with('classe')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('config.parascolaires', [
            'activites'         => $activites,
            'activiteEnEdition' => null,
            'eleves'            => $eleves,
        ]);
    }

    /**
     * INSCRIRE UN ÉLÈVE À UNE ACTIVITÉ PARASCOLAIRE
     */

    public function parascolairesInscrire(Request $request)
    {
        $this->verifierPermission('parascolaires.inscrire');
        $data = $request->validate([
            'activite_parascolaire_id' => [
                'required',
                'integer',
                'exists:activite_parascolaires,id',
            ],
            'eleve_id'                 => [
                'required',
                'integer',
                'exists:eleves,id',
            ],
            'observations'             => 'nullable|string|max:1000',
        ]);

        $activite = ActiviteParascolaire::findOrFail(
            $data['activite_parascolaire_id']
        );

        if (! $activite->actif) {
            return back()
                ->withErrors([
                    'activite_parascolaire_id' =>
                    'Cette activité est désactivée. Impossible d’inscrire un élève.',
                ])
                ->withInput();
        }

        $anneeScolaire = AnneeScolaire::where('active', true)->first();

        if (! $anneeScolaire) {
            return back()->with(
                'error',
                'Aucune année scolaire active n’a été trouvée.'
            );
        }

        $eleve = Eleve::findOrFail($data['eleve_id']);

        if (! $eleve->classe_id) {
            return back()->with(
                'error',
                'Cet élève n’est associé à aucune classe. Impossible de créer sa créance.'
            );
        }

        $inscriptionExiste = InscriptionActivite::where(
            'eleve_id',
            $eleve->id
        )
            ->where('activite_parascolaire_id', $activite->id)
            ->where('annee_scolaire_id', $anneeScolaire->id)
            ->exists();

        if ($inscriptionExiste) {
            return back()->with(
                'error',
                'Cet élève est déjà inscrit à cette activité pour cette année scolaire.'
            );
        }

        DB::transaction(function () use (
            $eleve,
            $activite,
            $anneeScolaire,
            $data
        ) {
            // 1. Enregistrer l'inscription acceptée.
            $inscription = InscriptionActivite::create([
                'eleve_id'                 => $eleve->id,
                'activite_parascolaire_id' => $activite->id,
                'annee_scolaire_id'        => $anneeScolaire->id,
                'date_demande'             => now()->toDateString(),
                'tarif_applique'           => $activite->tarif_indicatif ?? 0,
                'statut'                   => 'acceptee',
                'observations'             => $data['observations'] ?? null,
            ]);

            $montant = (float) $inscription->tarif_applique;

            // 2. Une activité gratuite ne génère aucune créance.
            if (
                $activite->periodicite === 'Gratuit'
                || $montant <= 0
            ) {
                return;
            }

            // 3. Retrouver ou créer le type de frais de cette activité.
            $typeFrais = TypeFrais::firstOrCreate(
                [
                    'activite_parascolaire_id' => $activite->id,
                ],
                [
                    'nom'         => 'Activité parascolaire - ' . $activite->nom,
                    'description' => 'Frais liés à l’activité parascolaire.',
                    'frequence'   => 'unique',
                    'actif'       => true,
                ]
            );

            // 4. Retrouver ou créer le tarif financier
            // correspondant à l'année et à la classe de l'élève.
            $tarifFrais = TarifFrais::firstOrCreate(
                [
                    'type_frais_id'     => $typeFrais->id,
                    'annee_scolaire_id' => $anneeScolaire->id,
                    'classe_id'         => $eleve->classe_id,
                ],
                [
                    'montant'    => $montant,
                    'date_debut' => now()->toDateString(),
                    'date_fin'   => null,
                    'actif'      => true,
                ]
            );

            // 5. Créer la créance dans le système financier existant.
            // Le montant est celui enregistré au moment de l'inscription.
            EleveFrais::firstOrCreate(
                [
                    'inscription_activite_id' => $inscription->id,
                ],
                [
                    'eleve_id'       => $eleve->id,
                    'tarif_frais_id' => $tarifFrais->id,
                    'libelle'        => 'Activité parascolaire : ' . $activite->nom,
                    'cle_periode'    => 'ACT-' . $inscription->id,
                    'montant_du'     => $montant,
                    'mois'           => null,
                    'annee'          => now()->year,
                    'date_echeance'  => null,
                    'statut'         => 'impaye',
                ]
            );
        });

        return redirect()
            ->route('config.parascolaires')
            ->with(
                'success',
                'L’élève a été inscrit avec succès à l’activité « '
                . $activite->nom
                . ' ». La créance a été intégrée au module financier si l’activité est payante.'
            );
    }

    public function parascolairesStore(
        Request $request,
        ImageStorageService $imageStorage
    ) {
        $this->verifierPermission('parascolaires.creer');

        $data = $request->validate([
            'nom'             => 'required|string|max:150',
            'categorie'       => 'required|string|max:100',
            'description'     => 'nullable|string',
            'tarif_indicatif' => 'nullable|numeric|min:0',
            'periodicite'     => 'nullable|string|max:50',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'jours'           => 'nullable|array',
            'jours.*'         => 'in:lundi,mardi,mercredi,jeudi,vendredi,samedi,dimanche',
            'heure_debut'     => 'nullable|date_format:H:i',
            'heure_fin'       => 'nullable|date_format:H:i',
            'actif'           => 'nullable|boolean',
        ]);

        $data['jours'] = $data['jours'] ?? [];
        $data['actif'] = $request->boolean('actif');

        if (
            ! empty($data['heure_debut']) &&
            ! empty($data['heure_fin']) &&
            $data['heure_fin'] <= $data['heure_debut']
        ) {
            return back()
                ->withErrors([
                    'heure_fin' => 'L’heure de fin doit être après l’heure de début.',
                ])
                ->withInput();
        }

        $nouvelleImage = null;

        try {
            if ($request->hasFile('image')) {
                $nouvelleImage = $imageStorage->store(
                    $request->file('image'),
                    'activites'
                );

                $data['image'] = $nouvelleImage;
            }

            ActiviteParascolaire::create($data);

        } catch (\Throwable $e) {
            if ($nouvelleImage) {
                $imageStorage->delete($nouvelleImage);
            }

            throw $e;
        }

        return redirect()
            ->route('config.parascolaires')
            ->with('success', 'Activité parascolaire créée avec succès.');
    }

    public function parascolairesEdit(ActiviteParascolaire $activite)
    {
        $this->verifierPermission('parascolaires.modifier');
        $activites = ActiviteParascolaire::latest()->get();

        $eleves = Eleve::with('classe')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('config.parascolaires', [
            'activites'         => $activites,
            'activiteEnEdition' => $activite,
            'eleves'            => $eleves,
        ]);
    }

    public function parascolairesUpdate(
        Request $request,
        ActiviteParascolaire $activite,
        ImageStorageService $imageStorage
    ) {
        $this->verifierPermission('parascolaires.modifier');

        $data = $request->validate([
            'nom'             => 'required|string|max:150',
            'categorie'       => 'required|string|max:100',
            'description'     => 'nullable|string',
            'tarif_indicatif' => 'nullable|numeric|min:0',
            'periodicite'     => 'nullable|string|max:50',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'jours'           => 'nullable|array',
            'jours.*'         => 'in:lundi,mardi,mercredi,jeudi,vendredi,samedi,dimanche',
            'heure_debut'     => 'nullable|date_format:H:i',
            'heure_fin'       => 'nullable|date_format:H:i',
            'actif'           => 'nullable|boolean',
        ]);

        $data['jours'] = $data['jours'] ?? [];
        $data['actif'] = $request->boolean('actif');

        if (
            ! empty($data['heure_debut']) &&
            ! empty($data['heure_fin']) &&
            $data['heure_fin'] <= $data['heure_debut']
        ) {
            return back()
                ->withErrors([
                    'heure_fin' => 'L’heure de fin doit être après l’heure de début.',
                ])
                ->withInput();
        }

        $ancienneImage = $activite->image;
        $nouvelleImage = null;

        try {
            if ($request->hasFile('image')) {
                $nouvelleImage = $imageStorage->store(
                    $request->file('image'),
                    'activites'
                );

                $data['image'] = $nouvelleImage;
            }

            $activite->update($data);

        } catch (\Throwable $e) {
            if ($nouvelleImage) {
                $imageStorage->delete($nouvelleImage);
            }

            throw $e;
        }

        // Supprimer l'ancienne image uniquement après la mise à jour réussie.
        if ($nouvelleImage && $ancienneImage) {
            $imageStorage->delete($ancienneImage);
        }

        return redirect()
            ->route('config.parascolaires')
            ->with('success', 'Activité parascolaire modifiée avec succès.');
    }

    public function parascolairesToggle(ActiviteParascolaire $activite)
    {
        $this->verifierPermission('parascolaires.modifier');
        $activite->update([
            'actif' => ! $activite->actif,
        ]);

        return redirect()
            ->route('config.parascolaires')
            ->with('success', 'Statut de l’activité modifié avec succès.');
    }

    public function parascolairesDestroy(
        ActiviteParascolaire $activite,
        ImageStorageService $imageStorage
    ) {
        $this->verifierPermission('parascolaires.supprimer');

        $ancienneImage = $activite->image;

        $activite->delete();

        if ($ancienneImage) {
            $imageStorage->delete($ancienneImage);
        }

        return redirect()
            ->route('config.parascolaires')
            ->with('success', 'Activité parascolaire supprimée avec succès.');
    }
}