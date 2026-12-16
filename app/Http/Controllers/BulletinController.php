<?php
namespace App\Http\Controllers;

use App\Models\Bulletin;
use App\Models\ClasseMatiereCoefficient;
use App\Models\EcoleSetting;
use App\Models\Eleve;
use App\Models\Note;
use App\Models\Periode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BulletinController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté.
     */
    private function ecoleId(): int
    {
        $ecoleId = Auth::user()?->ecole_id;

        abort_unless(
            $ecoleId,
            403,
            'Aucun établissement associé à votre compte.'
        );

        return (int) $ecoleId;
    }

    /**
     * Vérifier que l'élève appartient à l'établissement.
     */
    private function verifierEleve(Eleve $eleve): void
    {
        abort_unless(
            (int) $eleve->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Vérifier que le bulletin appartient à l'établissement.
     */
    private function verifierBulletinEcole(Bulletin $bulletin): void
    {
        abort_unless(
            (int) $bulletin->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Vérifier l'accès d'un utilisateur à un bulletin.
     */
    private function verifierAccesBulletin(Bulletin $bulletin): void
    {
        $user = Auth::user();

        if (! $user) {
            abort(401, 'Vous devez être connecté.');
        }

        $ecoleId = $this->ecoleId();

        // Vérification obligatoire de l'établissement avant les rôles.
        $this->verifierBulletinEcole($bulletin);

        // Vérifier également l'appartenance de l'élève.
        $eleve = Eleve::where('ecole_id', $ecoleId)
            ->whereKey($bulletin->eleve_id)
            ->firstOrFail();

        // Administrateur de l'établissement.
        if (
            (int) $user->id === 1 ||
            $user->hasRole('Administrateur')
        ) {
            return;
        }

        // Directeur et enseignant.
        if (
            $user->hasRole('Directeur') ||
            $user->hasRole('Enseignant')
        ) {
            abort_unless(
                $user->aPermission('bulletins.afficher'),
                403,
                'Vous n’avez pas la permission de consulter les bulletins.'
            );

            return;
        }

        // Élève : uniquement son propre bulletin.
        if (
            $user->hasRole('eleve') ||
            $user->hasRole('Eleve') ||
            $user->hasRole('Élève')
        ) {
            $eleveUser = $user->eleve;

            if (
                $eleveUser &&
                (int) $eleveUser->ecole_id === $ecoleId &&
                (int) $eleveUser->id === (int) $eleve->id
            ) {
                return;
            }

            abort(
                403,
                'Vous ne pouvez consulter que votre propre bulletin.'
            );
        }

        // Parent : uniquement les bulletins de ses enfants.
        if ($user->hasRole('Parent')) {
            $parent = $user->parentEleve;

            if (
                $parent &&
                (int) $parent->ecole_id === $ecoleId &&
                $parent->eleves()
                ->where('eleves.ecole_id', $ecoleId)
                ->where('eleves.id', $eleve->id)
                ->exists()
            ) {
                return;
            }

            abort(
                403,
                'Vous ne pouvez consulter que les bulletins de vos enfants.'
            );
        }

        abort(403, 'Accès au bulletin interdit.');
    }

    /**
     * Vérifier qu'une période appartient à l'établissement.
     */
    private function verifierPeriode(int $periodeId): Periode
    {
        return Periode::where('ecole_id', $this->ecoleId())
            ->findOrFail($periodeId);
    }

    /**
     * Vérifier que l'élève et ses matières appartiennent à la même école.
     */
    private function verifierMatiereEleve(Eleve $eleve, int $matiereId): void
    {
        abort_unless(
            $eleve->classe &&
            (int) $eleve->classe->ecole_id === $this->ecoleId() &&
            $eleve->classe->matieres()
                ->where('matieres.ecole_id', $this->ecoleId())
                ->where('matieres.id', $matiereId)
                ->exists(),
            422,
            'Cette matière ne correspond pas à la classe de cet élève.'
        );
    }

    // =========================================================
    // PAGE SAISIE
    // =========================================================

    public function saisie()
    {
        $user = Auth::user();

        if (! $user) {
            abort(401, 'Vous devez être connecté.');
        }

        abort_unless(
            $user->aPermission('notes.voir'),
            403,
            'Vous n’avez pas la permission de consulter la saisie des notes.'
        );

        $ecoleId = $this->ecoleId();

        $eleves = Eleve::where('ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->get();

        $periodes = Periode::where('ecole_id', $ecoleId)
            ->get();

        return view(
            'bulletin.saisie',
            compact('eleves', 'periodes')
        );
    }

    // =========================================================
    // CHARGER ELEVE + MATIERES (AJAX)
    // =========================================================

    public function getEleve($id)
    {
        $user = Auth::user();

        if (! $user) {
            abort(401, 'Vous devez être connecté.');
        }

        abort_unless(
            $user->aPermission('notes.voir'),
            403,
            'Vous n’avez pas la permission de consulter les notes.'
        );

        $ecoleId = $this->ecoleId();

        $eleve = Eleve::where('ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId)
                        ->with([
                            'matieres' => function ($query) use ($ecoleId) {
                                $query->where('matieres.ecole_id', $ecoleId);
                            },
                        ]);
                },
            ])
            ->findOrFail($id);

        $periodes = Periode::where('ecole_id', $ecoleId)
            ->get();

        $notes = Note::where('ecole_id', $ecoleId)
            ->where('eleve_id', $eleve->id)
            ->get()
            ->groupBy('periode_id')
            ->map(function ($notesPeriode) {
                return $notesPeriode
                    ->groupBy('type')
                    ->map(function ($notesType) {
                        return $notesType->keyBy('matiere_id');
                    });
            });

        $coefficients = ClasseMatiereCoefficient::where('classe_id', $eleve->classe_id)
            ->whereHas('classe', function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            })
            ->whereHas('matiere', function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            })
            ->pluck('coef', 'matiere_id')
            ->toArray();

        return view(
            'bulletin.partials.notes_form',
            [
                'eleve'        => $eleve,
                'matieres'     => $eleve->classe
                    ? $eleve->classe->matieres
                    : collect(),
                'periodes'     => $periodes,
                'notes'        => $notes,
                'coefficients' => $coefficients,
            ]
        );
    }

    // =========================================================
    // ENREGISTRER NOTES
    // =========================================================

    public function store(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            abort(401, 'Vous devez être connecté.');
        }

        $ecoleId = $this->ecoleId();

        $request->validate([
            'eleve_id'       => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'type'           => [
                'required',
                'in:journalier,composition',
            ],
            'periode_id'     => [
                'required',
                'integer',
                Rule::exists('periodes', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'notes'          => [
                'required',
                'array',
                'min:1',
            ],
            'notes.*.valeur' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'notes.*.coef'   => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'notes.*.base'   => [
                'nullable',
                'numeric',
                'min:0.01',
            ],
        ]);

        $eleve = Eleve::where('ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->findOrFail($request->eleve_id);

        $this->verifierPeriode((int) $request->periode_id);

        abort_unless(
            $eleve->classe,
            422,
            'Cet élève ne possède pas de classe valide.'
        );

        // Vérifier toutes les matières avant tout enregistrement.
        foreach ($request->notes as $matiereId => $data) {
            if (
                ! ctype_digit((string) $matiereId) ||
                (int) $matiereId <= 0
            ) {
                abort(422, 'Une matière sélectionnée est invalide.');
            }

            $this->verifierMatiereEleve($eleve, (int) $matiereId);

            $noteExiste = Note::where('ecole_id', $ecoleId)
                ->where('eleve_id', $eleve->id)
                ->where('matiere_id', $matiereId)
                ->where('type', $request->type)
                ->where('periode_id', $request->periode_id)
                ->exists();

            if ($noteExiste && ! $user->aPermission('notes.modifier')) {
                abort(
                    403,
                    'Vous n’avez pas la permission de modifier les notes existantes.'
                );
            }

            if (! $noteExiste && ! $user->aPermission('notes.creer')) {
                abort(
                    403,
                    'Vous n’avez pas la permission de créer des notes.'
                );
            }
        }

        DB::transaction(function () use (
            $request,
            $ecoleId,
            $eleve
        ) {
            foreach ($request->notes as $matiereId => $data) {
                Note::updateOrCreate(
                    [
                        'ecole_id'   => $ecoleId,
                        'eleve_id'   => $eleve->id,
                        'matiere_id' => $matiereId,
                        'type'       => $request->type,
                        'periode_id' => $request->periode_id,
                    ],
                    [
                        'valeur' => $data['valeur'] ?? 0,
                        'coef'   => $data['coef'] ?? 1,
                        'base'   => $data['base'] ?? 20,
                    ]
                );
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Notes enregistrées',
        ]);
    }

    // =========================================================
    // INDEX
    // =========================================================

    public function index()
    {
        $this->ecoleId();

        return view('bulletin.index');
    }

    public function validation()
    {
        $this->ecoleId();

        return view('bulletin.validation');
    }

    // =========================================================
    // VÉRIFIER LES PÉRIODES
    // =========================================================

    public function verifierPeriodes(Request $request)
    {
        $user = Auth::user();

        abort_unless($user, 401);

        abort_unless(
            $user->aPermission('notes.voir'),
            403,
            'Vous n’avez pas la permission de consulter les notes.'
        );
        $ecoleId = $this->ecoleId();

        $request->validate([
            'eleve_id'   => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'periodes'   => [
                'required',
                'array',
                'min:1',
            ],
            'periodes.*' => [
                'required',
                'integer',
                Rule::exists('periodes', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
        ]);

        $eleveId = $request->eleve_id;

        foreach ($request->periodes as $periodeId) {
            $existe = Note::where('ecole_id', $ecoleId)
                ->where('eleve_id', $eleveId)
                ->where('periode_id', $periodeId)
                ->exists();

            if (! $existe) {
                return response()->json([
                    'success' => false,
                    'periode' => $periodeId,
                ]);
            }
        }

        return response()->json([
            'success' => true,
        ]);
    }

    // =========================================================
    // ÉTAPE 1 : RÉCEPTION DU FORMULAIRE (POST)
    // =========================================================

    public function afficherBulletin(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            abort(401, 'Vous devez être connecté.');
        }

        abort_unless(
            $user->aPermission('bulletins.creer'),
            403,
            'Vous n’avez pas la permission de générer un bulletin.'
        );

        $ecoleId = $this->ecoleId();

        $request->validate([
            'eleve_id'   => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'periodes'   => [
                'required',
                'array',
                'min:1',
            ],
            'periodes.*' => [
                'required',
                'integer',
                Rule::exists('periodes', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
        ]);

        return redirect()->route('bulletin.affichageGet', [
            'eleve_id' => $request->eleve_id,
            'periodes' => $request->periodes,
        ]);
    }

    // =========================================================
    // ÉTAPE 2 : AFFICHAGE DU BULLETIN (GET)
    // =========================================================

    public function afficherBulletinGet(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            abort(401, 'Vous devez être connecté.');
        }

        abort_unless(
            $user->aPermission('bulletins.creer'),
            403,
            'Vous n’avez pas la permission de générer un bulletin.'
        );

        $ecoleId = $this->ecoleId();

        $request->validate([
            'eleve_id'   => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'periodes'   => [
                'required',
                'array',
                'min:1',
            ],
            'periodes.*' => [
                'required',
                'integer',
                Rule::exists('periodes', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
        ]);

        $eleve = Eleve::where('ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId)
                        ->with([
                            'matieres' => function ($query) use ($ecoleId) {
                                $query->where('matieres.ecole_id', $ecoleId);
                            },
                        ]);
                },
            ])
            ->findOrFail($request->eleve_id);

        $ordreMatieres = $eleve->classe
            ? $eleve->classe->matieres->pluck('pivot.ordre', 'id')
            : collect();

        $bulletins = [];

        foreach ($request->periodes as $periodeId) {
            $periode = Periode::where('ecole_id', $ecoleId)
                ->findOrFail($periodeId);

            $notes = Note::where('ecole_id', $ecoleId)
                ->where('eleve_id', $eleve->id)
                ->where('periode_id', $periodeId)
                ->with([
                    'matiere' => function ($query) use ($ecoleId) {
                        $query->where('ecole_id', $ecoleId);
                    },
                ])
                ->get()
                ->sortBy(function ($note) use ($ordreMatieres) {
                    return $ordreMatieres[$note->matiere_id] ?? PHP_INT_MAX;
                })
                ->values();

            $total = $notes->sum('valeur');
            $coef  = $notes->sum('coef');

            $moyenne = $coef > 0
                ? $total / $coef
                : 0;

            $bulletins[] = [
                'periode' => $periode,
                'notes'   => $notes,
                'moyenne' => $moyenne,
            ];
        }

        $ecole = EcoleSetting::where('ecole_id', $ecoleId)
            ->first();

        $logoEcole = app(\App\Services\ImageStorageService::class)
            ->dataUri($ecole?->logo);

        if (!$logoEcole) {
            $defaultLogo = public_path('images/logo-edumanage.jpeg');

            if (is_file($defaultLogo)) {
                $logoEcole = 'data:image/jpeg;base64,' .
                    base64_encode(file_get_contents($defaultLogo));
            }
        }

        return view(
            'bulletin.affichage',
            compact('eleve', 'bulletins', 'ecole', 'logoEcole')
        );
    }

    // =========================================================
    // ENREGISTRER IMAGE BASE64
    // =========================================================

    public function saveImage(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            abort(401, 'Vous devez être connecté.');
        }

        $ecoleId = $this->ecoleId();

        $request->validate([
            'eleve_id'     => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'image'        => [
                'required',
                'string',
                'max:20000000',
            ],
            'periodes_ids' => [
                'required',
                'string',
            ],
        ]);

        if (
            (int) $user->id !== 1 &&
            ! $user->hasRole('Administrateur')
        ) {
            abort_unless(
                $user->aPermission('bulletins.creer'),
                403,
                'Vous n’avez pas la permission de créer un bulletin.'
            );
        }

        $eleve = Eleve::where('ecole_id', $ecoleId)
            ->findOrFail($request->eleve_id);

        // Normaliser les périodes.
        $normaliserPeriodes = function ($valeur) {
            $ids = explode(',', (string) $valeur);

            $ids = array_map('trim', $ids);

            foreach ($ids as $id) {
                if (
                    $id === '' ||
                    ! ctype_digit($id) ||
                    (int) $id <= 0
                ) {
                    return null;
                }
            }

            $ids = array_unique(array_map('intval', $ids));

            sort($ids, SORT_NUMERIC);

            return implode(',', $ids);
        };

        $periodesNormalisees = $normaliserPeriodes(
            $request->periodes_ids
        );

        if (! $periodesNormalisees) {
            return response()->json([
                'ok'      => false,
                'message' => 'Les périodes sélectionnées sont invalides.',
            ], 422);
        }

        // Vérifier que toutes les périodes appartiennent à cette école.
        $periodeIds = array_map(
            'intval',
            explode(',', $periodesNormalisees)
        );

        $nombrePeriodes = Periode::where('ecole_id', $ecoleId)
            ->whereIn('id', $periodeIds)
            ->count();

        if ($nombrePeriodes !== count($periodeIds)) {
            return response()->json([
                'ok'      => false,
                'message' => 'Une ou plusieurs périodes ne sont pas valides pour cet établissement.',
            ], 422);
        }

        // Vérifier le format de l'image.
        if (! preg_match(
            '/^data:image\/(png|jpeg|jpg|gif|webp);base64,(.*)$/s',
            $request->image,
            $matches
        )) {
            return response()->json([
                'ok'      => false,
                'message' => 'Le format de l’image est invalide.',
            ], 422);
        }

        $imageDecodee = base64_decode($matches[2], true);

        if ($imageDecodee === false) {
            return response()->json([
                'ok'      => false,
                'message' => 'Impossible de décoder l’image.',
            ], 422);
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))
            ->buffer($imageDecodee);

        if (! in_array($mime, [
            'image/png',
            'image/jpeg',
            'image/gif',
            'image/webp',
        ], true)) {
            return response()->json([
                'ok'      => false,
                'message' => 'Le contenu fourni n’est pas une image valide.',
            ], 422);
        }

        try {
            $resultat = DB::transaction(function () use (
                $eleve,
                $request,
                $normaliserPeriodes,
                $periodesNormalisees,
                $ecoleId
            ) {
                $bulletinsEleve = Bulletin::where('ecole_id', $ecoleId)
                    ->where('eleve_id', $eleve->id)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $bulletinsCorrespondants = $bulletinsEleve->filter(
                    function ($bulletin) use (
                        $normaliserPeriodes,
                        $periodesNormalisees
                    ) {
                        return $normaliserPeriodes(
                            $bulletin->periodes_ids
                        ) === $periodesNormalisees;
                    }
                );

                if ($bulletinsCorrespondants->isNotEmpty()) {
                    $bulletin = $bulletinsCorrespondants->first();

                    foreach ($bulletinsCorrespondants->skip(1) as $doublon) {
                        $doublon->delete();
                    }

                    $bulletin->update([
                        'image_base64' => $request->image,
                        'periodes_ids' => $periodesNormalisees,
                    ]);

                    return [
                        'bulletin' => $bulletin,
                        'action'   => 'updated',
                    ];
                }

                $bulletin = Bulletin::create([
                    'ecole_id'     => $ecoleId,
                    'eleve_id'     => $eleve->id,
                    'image_base64' => $request->image,
                    'periodes_ids' => $periodesNormalisees,
                ]);

                return [
                    'bulletin' => $bulletin,
                    'action'   => 'created',
                ];
            });

            return response()->json([
                'ok'      => true,
                'id'      => $resultat['bulletin']->id,
                'action'  => $resultat['action'],
                'message' => $resultat['action'] === 'updated'
                    ? 'Le bulletin existant a été remplacé avec succès.'
                    : 'Le bulletin a été enregistré avec succès.',
            ]);

        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'ok'      => false,
                'message' => 'Une erreur est survenue lors de l’enregistrement du bulletin.',
            ], 500);
        }
    }

    // =========================================================
    // VOIR IMAGE
    // =========================================================

    public function voirImage($id)
    {
        $ecoleId = $this->ecoleId();

        $bulletin = Bulletin::where('ecole_id', $ecoleId)
            ->with('eleve')
            ->findOrFail($id);

        $this->verifierAccesBulletin($bulletin);

        return view(
            'bulletin.voir',
            compact('bulletin')
        );
    }

    // =========================================================
    // TÉLÉCHARGER IMAGE
    // =========================================================

    public function downloadImage($id)
    {
        $ecoleId = $this->ecoleId();

        $bulletin = Bulletin::where('ecole_id', $ecoleId)
            ->with('eleve')
            ->findOrFail($id);

        $this->verifierAccesBulletin($bulletin);

        abort_unless(
            Auth::user()->aPermission('bulletins.telecharger'),
            403,
            'Vous n’avez pas la permission de télécharger les bulletins.'
        );

        $data = $bulletin->image_base64;

        if (! preg_match(
            '/^data:image\/[a-zA-Z0-9.+-]+;base64,(.*)$/s',
            $data,
            $matches
        )) {
            abort(422, 'Le contenu de l’image du bulletin est invalide.');
        }

        $image = base64_decode($matches[1], true);

        if ($image === false) {
            abort(422, 'Impossible de décoder l’image du bulletin.');
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($image);

        if (! in_array($mime, [
            'image/png',
            'image/jpeg',
            'image/gif',
            'image/webp',
        ], true)) {
            abort(422, 'Le fichier enregistré n’est pas une image valide.');
        }

        $extension = match ($mime) {
            'image/png'  => 'png',
            'image/jpeg' => 'jpg',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
        };

        return response($image)
            ->header('Content-Type', $mime)
            ->header(
                'Content-Disposition',
                'attachment; filename="bulletin_' . $id . '.' . $extension . '"'
            );
    }

    // =========================================================
    // IMPRIMER IMAGE
    // =========================================================

    public function printImage($id)
    {
        $ecoleId = $this->ecoleId();

        $bulletin = Bulletin::where('ecole_id', $ecoleId)
            ->with('eleve')
            ->findOrFail($id);

        $this->verifierAccesBulletin($bulletin);

        abort_unless(
            Auth::user()->aPermission('bulletins.imprimer'),
            403,
            'Vous n’avez pas la permission d’imprimer les bulletins.'
        );

        return view(
            'bulletin.print',
            compact('bulletin')
        );
    }

    // =========================================================
    // GÉNÉRER
    // =========================================================

    public function generer()
    {
        $user = Auth::user();

        if (! $user) {
            abort(401, 'Vous devez être connecté.');
        }

        abort_unless(
            $user->aPermission('bulletins.voir'),
            403,
            'Vous n’avez pas la permission de consulter la liste des bulletins.'
        );

        $ecoleId = $this->ecoleId();

        $eleves = Eleve::where('ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->get();

        $periodes = Periode::where('ecole_id', $ecoleId)
            ->get();

        return view(
            'bulletin.generer',
            compact('eleves', 'periodes')
        );
    }

    // =========================================================
    // RECHERCHER UN BULLETIN DIRECTEMENT
    // =========================================================

    public function voirDirect(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $request->validate([
            'eleve_id' => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'periodes' => [
                'required',
                'string',
            ],
        ]);

        $bulletin = Bulletin::where('ecole_id', $ecoleId)
            ->where('eleve_id', $request->eleve_id)
            ->where('periodes_ids', $request->periodes)
            ->latest()
            ->first();

        if (! $bulletin) {
            return back()->with(
                'error',
                'Aucun bulletin enregistré pour ces périodes.'
            );
        }

        $this->verifierAccesBulletin($bulletin);

        return view(
            'bulletin.voir',
            compact('bulletin')
        );
    }

    // =========================================================
    // TÉLÉCHARGEMENT DIRECT
    // =========================================================

    public function downloadDirect(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $request->validate([
            'eleve_id' => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'periodes' => [
                'required',
                'string',
            ],
        ]);

        $bulletin = Bulletin::where('ecole_id', $ecoleId)
            ->where('eleve_id', $request->eleve_id)
            ->where('periodes_ids', $request->periodes)
            ->latest()
            ->firstOrFail();

        $this->verifierAccesBulletin($bulletin);

        $data = $bulletin->image_base64;

        if (! preg_match(
            '/^data:image\/([a-zA-Z0-9.+-]+);base64,(.*)$/s',
            $data,
            $matches
        )) {
            abort(422, 'Le contenu de l’image du bulletin est invalide.');
        }

        $imageDecodee = base64_decode($matches[2], true);

        if ($imageDecodee === false) {
            abort(422, 'Impossible de décoder l’image du bulletin.');
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))
            ->buffer($imageDecodee);

        if (! in_array($mime, [
            'image/png',
            'image/jpeg',
            'image/gif',
            'image/webp',
        ], true)) {
            abort(422, 'Le fichier enregistré n’est pas une image valide.');
        }

        $extension = match ($mime) {
            'image/png'  => 'png',
            'image/jpeg' => 'jpg',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
        };

        return response($imageDecodee)
            ->header('Content-Type', $mime)
            ->header(
                'Content-Disposition',
                'attachment; filename="bulletin.' . $extension . '"'
            );
    }

    // =========================================================
    // IMPRESSION DIRECTE
    // =========================================================

    public function printDirect(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $request->validate([
            'eleve_id' => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'periodes' => [
                'required',
                'string',
            ],
        ]);

        $bulletin = Bulletin::where('ecole_id', $ecoleId)
            ->where('eleve_id', $request->eleve_id)
            ->where('periodes_ids', $request->periodes)
            ->latest()
            ->firstOrFail();

        $this->verifierAccesBulletin($bulletin);

        return view(
            'bulletin.print',
            compact('bulletin')
        );
    }

    // =========================================================
    // TÉLÉCHARGEMENT DIRECT PNG
    // =========================================================

    public function downloadDirectPng(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $request->validate([
            'eleve_id' => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'periodes' => [
                'required',
                'string',
            ],
        ]);

        $bulletin = Bulletin::where('ecole_id', $ecoleId)
            ->where('eleve_id', $request->eleve_id)
            ->where('periodes_ids', $request->periodes)
            ->latest()
            ->firstOrFail();

        $this->verifierAccesBulletin($bulletin);

        $data = $bulletin->image_base64;

        if (! preg_match(
            '/^data:image\/[a-zA-Z0-9.+-]+;base64,(.*)$/s',
            $data,
            $matches
        )) {
            abort(422, 'Le contenu de l’image du bulletin est invalide.');
        }

        $image = base64_decode($matches[1], true);

        if ($image === false) {
            abort(422, 'Impossible de décoder l’image du bulletin.');
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($image);

        if (! in_array($mime, [
            'image/png',
            'image/jpeg',
            'image/gif',
            'image/webp',
        ], true)) {
            abort(422, 'Le fichier enregistré n’est pas une image valide.');
        }

        $extension = match ($mime) {
            'image/png'  => 'png',
            'image/jpeg' => 'jpg',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
        };

        return response($image)
            ->header('Content-Type', $mime)
            ->header(
                'Content-Disposition',
                'attachment; filename="bulletin.' . $extension . '"'
            );
    }

    // =========================================================
    // TÉLÉCHARGEMENT DIRECT PDF
    // =========================================================

    public function downloadDirectPdf(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $request->validate([
            'eleve_id' => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'periodes' => [
                'required',
                'string',
            ],
        ]);

        $bulletin = Bulletin::where('ecole_id', $ecoleId)
            ->where('eleve_id', $request->eleve_id)
            ->where('periodes_ids', $request->periodes)
            ->latest()
            ->firstOrFail();

        $this->verifierAccesBulletin($bulletin);

        $pdf = Pdf::loadView(
            'bulletin.pdf',
            compact('bulletin')
        );

        return $pdf->download('bulletin.pdf');
    }
}