<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeriodeController extends Controller
{
    /**
     * Identifiant de l'établissement connecté.
     */
    private function ecoleId(): int
    {
        $user = auth()->user();

        if (! $user || ! $user->ecole_id) {
            abort(403, 'Aucun établissement associé à votre compte.');
        }

        return (int) $user->ecole_id;
    }

    /**
     * Vérifier que la période appartient à l'établissement connecté.
     */
    private function verifierPeriode(Periode $periode): void
    {
        abort_unless(
            (int) $periode->ecole_id === $this->ecoleId(),
            404
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LISTE DES PÉRIODES
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $ecoleId = $this->ecoleId();

        $periodes = Periode::where('ecole_id', $ecoleId)
            ->orderBy('date_debut', 'desc')
            ->get();

        return view('periodes.index', compact('periodes'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE CRÉATION
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $this->ecoleId();

        return view('periodes.create');
    }

    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER UNE PÉRIODE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255',
            ],
            'date_debut' => [
                'required',
                'date',
            ],
            'date_fin' => [
                'required',
                'date',
                'after_or_equal:date_debut',
            ],
        ]);

        Periode::create([
            'ecole_id' => $ecoleId,
            'nom' => $validated['nom'],
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
        ]);

        return redirect()
            ->route('periodes.index')
            ->with('success', 'Période ajoutée avec succès');
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE MODIFICATION
    |--------------------------------------------------------------------------
    */

    public function edit(Periode $periode)
    {
        $this->ecoleId();

        $this->verifierPeriode($periode);

        return view('periodes.edit', compact('periode'));
    }

    /*
    |--------------------------------------------------------------------------
    | MODIFIER UNE PÉRIODE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Periode $periode)
    {
        $this->verifierPeriode($periode);

        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255',
            ],
            'date_debut' => [
                'required',
                'date',
            ],
            'date_fin' => [
                'required',
                'date',
                'after_or_equal:date_debut',
            ],
        ]);

        DB::transaction(function () use ($periode, $validated, $ecoleId) {

            $periode = Periode::where('ecole_id', $ecoleId)
                ->lockForUpdate()
                ->findOrFail($periode->id);

            $periode->update([
                'nom' => $validated['nom'],
                'date_debut' => $validated['date_debut'],
                'date_fin' => $validated['date_fin'],
            ]);
        });

        return redirect()
            ->route('periodes.index')
            ->with('success', 'Période modifiée');
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPRIMER UNE PÉRIODE
    |--------------------------------------------------------------------------
    */

    public function destroy(Periode $periode)
    {
        $this->verifierPeriode($periode);

        $ecoleId = $this->ecoleId();

        DB::transaction(function () use ($periode, $ecoleId) {

            $periode = Periode::where('ecole_id', $ecoleId)
                ->lockForUpdate()
                ->findOrFail($periode->id);

            $periode->delete();
        });

        return redirect()
            ->route('periodes.index')
            ->with('success', 'Période supprimée');
    }
}