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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class ConfigController extends Controller
{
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
            'sexe'           => 'nullable|in:Masculin,FÃ©minin',
            'date_naissance' => 'nullable|date',
            'adresse'        => 'nullable|string|max:1000',
            'fonction'       => 'nullable|string|max:255',
            'statut'         => 'required|boolean',
        ]);

        $photo = null;

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('users', 'public');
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
                            'eleve_id' => 'Cet Ã©lÃ¨ve possÃ¨de dÃ©jÃ  un compte utilisateur.',
                        ]);
                    }
                }

                /*
            |--------------------------------------------------------------------------
            | CREATION DU COMPTE
            |--------------------------------------------------------------------------
            */

                $nomUtilisateur = $data['name'];

                // Pour un compte Ã©lÃ¨ve, reprendre le nom de sa fiche scolaire.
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
                            'parent_id' => 'Cette fiche parent possÃ¨de dÃ©jÃ  un compte utilisateur.',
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
                Storage::disk('public')->delete($photo);
            }

            throw $e;
        }

        return redirect()
            ->route('config.users.list')
            ->with('success', 'Utilisateur ajoutÃ© avec succÃ¨s.');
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

        $user->name           = $request->name;
        $user->email          = $request->email;
        $user->telephone      = $request->telephone;
        $user->sexe           = $request->sexe;
        $user->date_naissance = $request->date_naissance;
        $user->adresse        = $request->adresse;
        $user->fonction       = $request->fonction;
        $user->statut         = $request->statut;


        // MODIFICATION DU MOT DE PASSE PAR L'ADMINISTRATEUR
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // REMPLACEMENT DE LA PHOTO
        if ($request->hasFile('photo')) {

            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $user->photo = $request->file('photo')->store('users', 'public');
        }

        $user->save();

        return redirect()
            ->route('config.users.edit', $user)
            ->with('success', 'Modifications enregistrÃ©es avec succÃ¨s.');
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
            ->with('success', 'Configuration du pointage enregistrÃ©e avec succÃ¨s.');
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
                'nom'         => 'EspÃ¨ces',
                'description' => 'Paiement directement Ã  la caisse.',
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
                'nom'         => 'ChÃ¨que',
                'description' => 'Paiement par chÃ¨que.',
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
                'nom'         => 'EspÃ¨ces',
                'description' => 'Paiement directement Ã  la caisse.',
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
                'nom'         => 'ChÃ¨que',
                'description' => 'Paiement par chÃ¨que.',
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
            ->with('success', 'Les modes de paiement ont Ã©tÃ© enregistrÃ©s avec succÃ¨s.');
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVITÃ‰S PARASCOLAIRES
    |--------------------------------------------------------------------------
    */
    public function parascolaires()
    {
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
     * INSCRIRE UN Ã‰LÃˆVE Ã€ UNE ACTIVITÃ‰ PARASCOLAIRE
     */

    public function parascolairesInscrire(Request $request)
    {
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
                    'Cette activitÃ© est dÃ©sactivÃ©e. Impossible dâ€™inscrire un Ã©lÃ¨ve.',
                ])
                ->withInput();
        }

        $anneeScolaire = AnneeScolaire::where('active', true)->first();

        if (! $anneeScolaire) {
            return back()->with(
                'error',
                'Aucune annÃ©e scolaire active nâ€™a Ã©tÃ© trouvÃ©e.'
            );
        }

        $eleve = Eleve::findOrFail($data['eleve_id']);

        if (! $eleve->classe_id) {
            return back()->with(
                'error',
                'Cet Ã©lÃ¨ve nâ€™est associÃ© Ã  aucune classe. Impossible de crÃ©er sa crÃ©ance.'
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
                'Cet Ã©lÃ¨ve est dÃ©jÃ  inscrit Ã  cette activitÃ© pour cette annÃ©e scolaire.'
            );
        }

        DB::transaction(function () use (
            $eleve,
            $activite,
            $anneeScolaire,
            $data
        ) {
            // 1. Enregistrer l'inscription acceptÃ©e.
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

            // 2. Une activitÃ© gratuite ne gÃ©nÃ¨re aucune crÃ©ance.
            if (
                $activite->periodicite === 'Gratuit'
                || $montant <= 0
            ) {
                return;
            }

            // 3. Retrouver ou crÃ©er le type de frais de cette activitÃ©.
            $typeFrais = TypeFrais::firstOrCreate(
                [
                    'activite_parascolaire_id' => $activite->id,
                ],
                [
                    'nom'         => 'ActivitÃ© parascolaire - ' . $activite->nom,
                    'description' => 'Frais liÃ©s Ã  lâ€™activitÃ© parascolaire.',
                    'frequence'   => 'unique',
                    'actif'       => true,
                ]
            );

            // 4. Retrouver ou crÃ©er le tarif financier
            // correspondant Ã  l'annÃ©e et Ã  la classe de l'Ã©lÃ¨ve.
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

            // 5. CrÃ©er la crÃ©ance dans le systÃ¨me financier existant.
            // Le montant est celui enregistrÃ© au moment de l'inscription.
            EleveFrais::firstOrCreate(
                [
                    'inscription_activite_id' => $inscription->id,
                ],
                [
                    'eleve_id'       => $eleve->id,
                    'tarif_frais_id' => $tarifFrais->id,
                    'libelle'        => 'ActivitÃ© parascolaire : ' . $activite->nom,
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
                'Lâ€™Ã©lÃ¨ve a Ã©tÃ© inscrit avec succÃ¨s Ã  lâ€™activitÃ© Â« '
                . $activite->nom
                . ' Â». La crÃ©ance a Ã©tÃ© intÃ©grÃ©e au module financier si lâ€™activitÃ© est payante.'
            );
    }

    public function parascolairesEdit(ActiviteParascolaire $activite)
    {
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

    public function parascolairesUpdate(Request $request, ActiviteParascolaire $activite)
    {
        $data = $request->validate([
            'nom'             => 'required|string|max:150',
            'categorie'       => 'required|string|max:100',
            'description'     => 'nullable|string',
            'tarif_indicatif' => 'nullable|numeric|min:0',
            'periodicite'     => 'nullable|string|max:50',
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
                    'heure_fin' => 'Lâ€™heure de fin doit Ãªtre aprÃ¨s lâ€™heure de dÃ©but.',
                ])
                ->withInput();
        }

        $activite->update($data);

        return redirect()
            ->route('config.parascolaires')
            ->with('success', 'ActivitÃ© parascolaire modifiÃ©e avec succÃ¨s.');
    }

    public function parascolairesToggle(ActiviteParascolaire $activite)
    {
        $activite->update([
            'actif' => ! $activite->actif,
        ]);

        return redirect()
            ->route('config.parascolaires')
            ->with('success', 'Statut de lâ€™activitÃ© modifiÃ© avec succÃ¨s.');
    }

    public function parascolairesDestroy(ActiviteParascolaire $activite)
    {
        $activite->delete();

        return redirect()
            ->route('config.parascolaires')
            ->with('success', 'ActivitÃ© parascolaire supprimÃ©e avec succÃ¨s.');
    }
}