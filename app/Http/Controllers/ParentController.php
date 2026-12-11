<?php

namespace App\Http\Controllers;

class ParentController extends Controller
{
    /**
     * Vérifier l'établissement connecté.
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
     * Liste des parents.
     */
    public function index()
    {
        $this->ecoleId();

        return view('parents.index');
    }
}