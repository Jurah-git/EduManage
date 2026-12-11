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
use Spatie\Permission\PermissionRegistrar;

class ConfigController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté.
     */
    private function ecoleId(): int
    {
        $ecoleId = auth()->user()?->ecole_id;

        abort_if(! $ecoleId, 403, 'Aucun établissement associé à ce compte.');

        return (int) $ecoleId;
    }

    /**
     * Vérifier une permission.
     */
    private function verifierPermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->aPermission($permission),
            403,
            'Vous n’avez pas la permission d’effectuer cette action.'
        );
    }

    /**
     * Vérifier qu'un utilisateur appartient à l'établissement connecté.
     */
    private function verifierUtilisateur(User $user): void
    {
        abort_unless(
            (int) $user->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Vérifier qu'une activité appartient à l'établissement connecté.
     */
    private function verifierActivite(ActiviteParascolaire $activite): void
    {
        abort_unless(
            (int) $activite->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Récupérer les paramètres de l'établissement.
     */
    private function obtenirSetting(): EcoleSetting
    {
        return EcoleSetting::firstOrCreate([
            'ecole_id' => $this->ecoleId(),
        ]);
    }

    /**
     * Supprimer une photo utilisateur du stockage correspondant.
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
    | FORMULAIRE AJOUT UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public function usersCreate()
    {
        $ecoleId = $this->ecoleId();

        $parents = ParentEleve::where('ecole_id', $ecoleId)
            ->whereNull('user_id')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $eleves = Eleve::where('ecole_id', $ecoleId)
            ->whereNull('user_id')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        // Les rôles restent globaux, mais le rôle Super Administrateur SaaS
        // ne doit jamais être attribué depuis le panneau d'une école.
        $roles = Role::where('team_id', $ecoleId)
            ->where('guard_name', 'web')
            ->where('name', '!=', 'Super Administrateur SaaS')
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
    | LISTE UTILISATEURS
    |--------------------------------------------------------------------------
    */

    public function usersList()
    {
        $ecoleId = $this->ecoleId();

        $users = User::where('ecole_id', $ecoleId)
            ->latest()
            ->get();

        return view('config.users_list', compact('users'));
    }

    /*
    |--------------------------------------------------------------------------
    | DÉTAILS UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public function usersShow(User $user)
    {
        $this->verifierUtilisateur($user);

        return view('config.users_show', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | CRÉATION UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public function usersStore(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $registrar      = app(PermissionRegistrar::class);
        $ancienneEquipe = $registrar->getPermissionsTeamId();
        $registrar->setPermissionsTeamId($ecoleId);

        $data = $request->validate([
            'name'           => ['required', 'string', 'max:255'],

            // L'adresse email reste unique globalement dans la plateforme.
            'email'          => ['required', 'email', 'unique:users,email'],

            'password'       => ['required', 'string', 'min:8'],

            'role'           => [
                'required',
                Rule::exists('roles', 'name')
                    ->where(function ($query) use ($ecoleId) {
                        $query->where('team_id', $ecoleId)
                            ->where('guard_name', 'web')
                            ->where('name', '!=', 'Super Administrateur SaaS');
                    }),
            ],

            'parent_id'      => [
                'nullable',
                'required_if:role,Parent',
                'integer',
                Rule::exists('parents', 'id')
                    ->where('ecole_id', $ecoleId)
                    ->whereNull('user_id'),
            ],

            'eleve_id'       => [
                'nullable',
                'required_if:role,eleve',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId)
                    ->whereNull('user_id'),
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
                throw new \RuntimeException(
                    'Impossible d’enregistrer la photo sur Backblaze B2.'
                );
            }

            $photo = 'b2:' . $chemin;
        }

        try {
            DB::transaction(function () use ($data, $photo, $ecoleId) {

                /*
                |--------------------------------------------------------------------------
                | VÉRIFICATION ET VERROUILLAGE DE LA FICHE ÉLÈVE
                |--------------------------------------------------------------------------
                */

                $eleve = null;

                if ($data['role'] === 'eleve') {
                    $eleve = Eleve::where('ecole_id', $ecoleId)
                        ->whereKey($data['eleve_id'])
                        ->whereNull('user_id')
                        ->lockForUpdate()
                        ->first();

                    if (! $eleve) {
                        throw ValidationException::withMessages([
                            'eleve_id' => 'Cet élève possède déjà un compte utilisateur ou ne dépend pas de votre établissement.',
                        ]);
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | CRÉATION DU COMPTE
                |--------------------------------------------------------------------------
                */

                $nomUtilisateur = $data['name'];

                if ($eleve) {
                    $nomUtilisateur = trim(
                        ($eleve->nom ?? '') . ' ' . ($eleve->prenom ?? '')
                    );

                    if ($nomUtilisateur === '') {
                        $nomUtilisateur = $data['name'];
                    }
                }

                $user = User::create([
                    'ecole_id'       => $ecoleId,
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
                | ATTRIBUTION DU RÔLE
                |--------------------------------------------------------------------------
                */

                $role = Role::where('team_id', $ecoleId)
                    ->where('guard_name', 'web')
                    ->where('name', $data['role'])
                    ->firstOrFail();

                $user->assignRole($role);

                /*
                |--------------------------------------------------------------------------
                | ASSOCIATION DE LA FICHE PARENT
                |--------------------------------------------------------------------------
                */

                if ($data['role'] === 'Parent') {
                    $parent = ParentEleve::where('ecole_id', $ecoleId)
                        ->whereKey($data['parent_id'])
                        ->whereNull('user_id')
                        ->lockForUpdate()
                        ->first();

                    if (! $parent) {
                        throw ValidationException::withMessages([
                            'parent_id' => 'Cette fiche parent possède déjà un compte utilisateur ou ne dépend pas de votre établissement.',
                        ]);
                    }

                    $parent->user_id = $user->id;
                    $parent->save();
                }

                /*
                |--------------------------------------------------------------------------
                | ASSOCIATION DE LA FICHE ÉLÈVE
                |--------------------------------------------------------------------------
                */

                if ($data['role'] === 'eleve') {
                    $eleve->user_id = $user->id;
                    $eleve->save();
                }
            });

                } catch (\Throwable $e) {

            // Restaurer le contexte Spatie Teams en cas d'erreur.
            $registrar->setPermissionsTeamId($ancienneEquipe);

            if ($photo) {
                $this->supprimerPhotoUtilisateur($photo);
            }

            throw $e;
        }

        // Restaurer le contexte Spatie Teams après succès.
        $registrar->setPermissionsTeamId($ancienneEquipe);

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
        $this->verifierUtilisateur($user);

        return view('config.users_edit', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | MODIFICATION UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public function usersUpdate(Request $request, User $user)
    {
        $this->verifierUtilisateur($user);

        $request->validate([
            'name'           => ['required', 'string', 'max:255'],

            'email'          => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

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
            if ($nouvellePhoto) {
                $this->supprimerPhotoUtilisateur($nouvellePhoto);
            }

            throw $e;
        }

        if ($nouvellePhoto && $anciennePhoto) {
            $this->supprimerPhotoUtilisateur($anciennePhoto);
        }

        return redirect()
            ->route('config.users.edit', $user)
            ->with('success', 'Modifications enregistrées avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPRESSION UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public function usersDelete(User $user)
    {
        $this->verifierUtilisateur($user);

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
        $this->verifierPermission('pointage.voir');

        $setting = EcoleSetting::where('ecole_id', $this->ecoleId())
            ->first();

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
        $this->verifierPermission('pointage.modifier');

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

        $setting = $this->obtenirSetting();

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
        $setting = EcoleSetting::where('ecole_id', $this->ecoleId())
            ->first();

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
        $this->ecoleId();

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

        $setting = $this->obtenirSetting();

        $modes = array_replace_recursive(
            $modesParDefaut,
            $setting->modes_paiement_config ?? []
        );

        foreach ($modes as $key => &$mode) {
            $mode['actif'] = (bool) $request->input(
                "modes.$key.actif",
                false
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

        $ecoleId = $this->ecoleId();

        $activites = ActiviteParascolaire::where('ecole_id', $ecoleId)
            ->latest()
            ->get();

        $eleves = Eleve::where('ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('config.parascolaires', [
            'activites'         => $activites,
            'activiteEnEdition' => null,
            'eleves'            => $eleves,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | INSCRIRE UN ÉLÈVE À UNE ACTIVITÉ PARASCOLAIRE
    |--------------------------------------------------------------------------
    */

    public function parascolairesInscrire(Request $request)
    {
        $this->verifierPermission('parascolaires.inscrire');

        $ecoleId = $this->ecoleId();

        $data = $request->validate([
            'activite_parascolaire_id' => [
                'required',
                'integer',
                Rule::exists('activite_parascolaires', 'id')
                    ->where('ecole_id', $ecoleId),
            ],

            'eleve_id'                 => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],

            'observations'             => 'nullable|string|max:1000',
        ]);

        $activite = ActiviteParascolaire::where('ecole_id', $ecoleId)
            ->findOrFail($data['activite_parascolaire_id']);

        if (! $activite->actif) {
            return back()
                ->withErrors([
                    'activite_parascolaire_id' =>
                    'Cette activité est désactivée. Impossible d’inscrire un élève.',
                ])
                ->withInput();
        }

        $anneeScolaire = AnneeScolaire::where('ecole_id', $ecoleId)
            ->where('active', true)
            ->first();

        if (! $anneeScolaire) {
            return back()->with(
                'error',
                'Aucune année scolaire active n’a été trouvée.'
            );
        }

        $eleve = Eleve::where('ecole_id', $ecoleId)
            ->findOrFail($data['eleve_id']);

        if (! $eleve->classe_id) {
            return back()->with(
                'error',
                'Cet élève n’est associé à aucune classe. Impossible de créer sa créance.'
            );
        }

        // Vérifier également que la classe appartient à l'établissement.
        $classeValide = DB::table('classes')
            ->where('id', $eleve->classe_id)
            ->where('ecole_id', $ecoleId)
            ->exists();

        if (! $classeValide) {
            return back()->with(
                'error',
                'La classe associée à cet élève ne dépend pas de votre établissement.'
            );
        }

        $inscriptionExiste = InscriptionActivite::where('ecole_id', $ecoleId)
            ->where('eleve_id', $eleve->id)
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
            $data,
            $ecoleId
        ) {
            /*
            |--------------------------------------------------------------------------
            | CRÉER L'INSCRIPTION
            |--------------------------------------------------------------------------
            */

            $inscription = InscriptionActivite::create([
                'ecole_id'                 => $ecoleId,
                'eleve_id'                 => $eleve->id,
                'activite_parascolaire_id' => $activite->id,
                'annee_scolaire_id'        => $anneeScolaire->id,
                'date_demande'             => now()->toDateString(),
                'tarif_applique'           => $activite->tarif_indicatif ?? 0,
                'statut'                   => 'acceptee',
                'observations'             => $data['observations'] ?? null,
            ]);

            $montant = (float) $inscription->tarif_applique;

            /*
            |--------------------------------------------------------------------------
            | ACTIVITÉ GRATUITE
            |--------------------------------------------------------------------------
            */

            if (
                $activite->periodicite === 'Gratuit'
                || $montant <= 0
            ) {
                return;
            }

            /*
            |--------------------------------------------------------------------------
            | RETROUVER OU CRÉER LE TYPE DE FRAIS
            |--------------------------------------------------------------------------
            */

            $typeFrais = TypeFrais::firstOrCreate(
                [
                    'ecole_id'                 => $ecoleId,
                    'activite_parascolaire_id' => $activite->id,
                ],
                [
                    'nom'         => 'Activité parascolaire - ' . $activite->nom,
                    'description' => 'Frais liés à l’activité parascolaire.',
                    'frequence'   => 'unique',
                    'actif'       => true,
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | RETROUVER OU CRÉER LE TARIF FINANCIER
            |--------------------------------------------------------------------------
            */

            $tarifFrais = TarifFrais::firstOrCreate(
                [
                    'ecole_id'          => $ecoleId,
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

            /*
            |--------------------------------------------------------------------------
            | CRÉER LA CRÉANCE FINANCIÈRE
            |--------------------------------------------------------------------------
            */

            EleveFrais::firstOrCreate(
                [
                    'ecole_id'                => $ecoleId,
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

    /*
    |--------------------------------------------------------------------------
    | CRÉER UNE ACTIVITÉ PARASCOLAIRE
    |--------------------------------------------------------------------------
    */

    public function parascolairesStore(
        Request $request,
        ImageStorageService $imageStorage
    ) {
        $this->verifierPermission('parascolaires.creer');

        $ecoleId = $this->ecoleId();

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

        $data['ecole_id'] = $ecoleId;
        $data['jours']    = $data['jours'] ?? [];
        $data['actif']    = $request->boolean('actif');

        if (
            ! empty($data['heure_debut'])
            && ! empty($data['heure_fin'])
            && $data['heure_fin'] <= $data['heure_debut']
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

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE MODIFICATION ACTIVITÉ
    |--------------------------------------------------------------------------
    */

    public function parascolairesEdit(ActiviteParascolaire $activite)
    {
        $this->verifierPermission('parascolaires.modifier');
        $this->verifierActivite($activite);

        $ecoleId = $this->ecoleId();

        $activites = ActiviteParascolaire::where('ecole_id', $ecoleId)
            ->latest()
            ->get();

        $eleves = Eleve::where('ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('config.parascolaires', [
            'activites'         => $activites,
            'activiteEnEdition' => $activite,
            'eleves'            => $eleves,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | MODIFIER UNE ACTIVITÉ PARASCOLAIRE
    |--------------------------------------------------------------------------
    */

    public function parascolairesUpdate(
        Request $request,
        ActiviteParascolaire $activite,
        ImageStorageService $imageStorage
    ) {
        $this->verifierPermission('parascolaires.modifier');
        $this->verifierActivite($activite);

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
            ! empty($data['heure_debut'])
            && ! empty($data['heure_fin'])
            && $data['heure_fin'] <= $data['heure_debut']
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

            // Ne jamais permettre de changer l'établissement propriétaire.
            unset($data['ecole_id']);

            $activite->update($data);

        } catch (\Throwable $e) {
            if ($nouvelleImage) {
                $imageStorage->delete($nouvelleImage);
            }

            throw $e;
        }

        if ($nouvelleImage && $ancienneImage) {
            $imageStorage->delete($ancienneImage);
        }

        return redirect()
            ->route('config.parascolaires')
            ->with('success', 'Activité parascolaire modifiée avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVER / DÉSACTIVER UNE ACTIVITÉ
    |--------------------------------------------------------------------------
    */

    public function parascolairesToggle(ActiviteParascolaire $activite)
    {
        $this->verifierPermission('parascolaires.modifier');
        $this->verifierActivite($activite);

        $activite->update([
            'actif' => ! $activite->actif,
        ]);

        return redirect()
            ->route('config.parascolaires')
            ->with('success', 'Statut de l’activité modifié avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPRIMER UNE ACTIVITÉ
    |--------------------------------------------------------------------------
    */

    public function parascolairesDestroy(
        ActiviteParascolaire $activite,
        ImageStorageService $imageStorage
    ) {
        $this->verifierPermission('parascolaires.supprimer');
        $this->verifierActivite($activite);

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