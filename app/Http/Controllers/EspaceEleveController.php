<?php
namespace App\Http\Controllers;

use App\Models\Bulletin;
use App\Models\Note;
use App\Models\Periode;
use Illuminate\Http\Request;

class EspaceEleveController extends Controller
{
    /**
     * Récupérer exclusivement la fiche élève du compte connecté
     * dans son établissement.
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
            ->with([
                'classe' => function ($query) use ($user) {
                    $query->where('ecole_id', $user->ecole_id);
                },
            ])
            ->first();

        abort_if(
            ! $eleve,
            403,
            'Aucune fiche élève associée à votre compte.'
        );

        return $eleve;
    }

    /**
     * Tableau de bord personnel.
     */
    public function dashboard(Request $request)
    {
        $eleve = $this->eleveConnecte($request);

        $ecoleId = $eleve->ecole_id;

        $totalNotes = Note::where('ecole_id', $ecoleId)
            ->where('eleve_id', $eleve->id)
            ->count();

        $totalBulletins = Bulletin::where('ecole_id', $ecoleId)
            ->where('eleve_id', $eleve->id)
            ->count();

        return view('espace-eleve.dashboard', compact(
            'eleve',
            'totalNotes',
            'totalBulletins'
        ));
    }

    /**
     * Consulter uniquement ses propres notes.
     */
    public function notes(Request $request)
    {
        $eleve = $this->eleveConnecte($request);

        $ecoleId = $eleve->ecole_id;

        $notes = Note::with([
            'matiere' => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
            'periode' => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
        ])
            ->where('ecole_id', $ecoleId)
            ->where('eleve_id', $eleve->id)
            ->orderBy('periode_id')
            ->orderBy('matiere_id')
            ->orderBy('type')
            ->get();

        return view('espace-eleve.notes', compact(
            'eleve',
            'notes'
        ));
    }

    /**
     * Consulter uniquement ses propres bulletins.
     */
    public function bulletins(Request $request)
    {
        $eleve = $this->eleveConnecte($request);

        $bulletins = Bulletin::where('ecole_id', $eleve->ecole_id)
            ->where('eleve_id', $eleve->id)
            ->latest()
            ->get();

        foreach ($bulletins as $bulletin) {
            $this->preparerBulletin($bulletin, $eleve->ecole_id);
        }

        return view('espace-eleve.bulletins', compact(
            'eleve',
            'bulletins'
        ));
    }

    /**
     * Afficher un bulletin appartenant à l'élève connecté.
     */
    public function showBulletin(Request $request, int $bulletin)
    {
        $eleve = $this->eleveConnecte($request);

        $ecoleId = $eleve->ecole_id;

        $bulletin = Bulletin::where('ecole_id', $ecoleId)
            ->where('eleve_id', $eleve->id)
            ->findOrFail($bulletin);

        $this->preparerBulletin($bulletin, $ecoleId);

        $periodeIds = array_filter(
            array_map(
                'intval',
                explode(',', (string) $bulletin->periodes_ids)
            ),
            fn($id) => $id > 0
        );

        $notes = Note::with([
            'matiere' => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
            'periode' => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
        ])
            ->where('ecole_id', $ecoleId)
            ->where('eleve_id', $eleve->id)
            ->when(
                ! empty($periodeIds),
                fn($query) => $query->whereIn('periode_id', $periodeIds)
            )
            ->orderBy('periode_id')
            ->orderBy('matiere_id')
            ->orderBy('type')
            ->get();

        return view('espace-eleve.bulletin', compact(
            'eleve',
            'bulletin',
            'notes'
        ));
    }

    /**
     * Télécharger un bulletin appartenant à l'élève connecté.
     */
    public function downloadBulletin(Request $request, int $bulletin)
    {
        $eleve = $this->eleveConnecte($request);

        $bulletin = Bulletin::where('ecole_id', $eleve->ecole_id)
            ->where('eleve_id', $eleve->id)
            ->findOrFail($bulletin);

        $data = $bulletin->image_base64;

        if (
            ! is_string($data) ||
            ! preg_match(
                '/^data:image\/(png|jpeg|jpg|gif|webp);base64,(.*)$/s',
                $data,
                $matches
            )
        ) {
            abort(422, 'Le contenu du bulletin est invalide.');
        }

        $image = base64_decode($matches[2], true);

        if ($image === false) {
            abort(422, 'Impossible de décoder le bulletin.');
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($image);

        $extensions = [
            'image/png'  => 'png',
            'image/jpeg' => 'jpg',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
        ];

        abort_unless(
            isset($extensions[$mime]),
            422,
            'Le fichier du bulletin n’est pas une image valide.'
        );

        return response($image)
            ->header('Content-Type', $mime)
            ->header(
                'Content-Disposition',
                'attachment; filename="bulletin_' .
                $bulletin->id .
                '.' .
                $extensions[$mime] .
                '"'
            );
    }

    /**
     * Préparer l'image et les périodes d'un bulletin.
     */
    private function preparerBulletin(
        Bulletin $bulletin,
        int $ecoleId
    ): void {
        $bulletin->image_src    = null;
        $bulletin->periode_noms = [];

        $image = $bulletin->image_base64;

        if (
            is_string($image) &&
            preg_match(
                '/^data:image\/(png|jpeg|jpg|gif|webp);base64,(.*)$/s',
                $image,
                $matches
            )
        ) {
            $decoded = base64_decode($matches[2], true);

            if ($decoded !== false) {
                $bulletin->image_src = $image;
            }
        }

        $ids = array_filter(
            array_map(
                'intval',
                explode(',', (string) $bulletin->periodes_ids)
            ),
            fn($id) => $id > 0
        );

        if (! empty($ids)) {
            $bulletin->periode_noms = Periode::where('ecole_id', $ecoleId)
                ->whereIn('id', $ids)
                ->orderBy('date_debut')
                ->pluck('nom')
                ->toArray();
        }
    }
}
