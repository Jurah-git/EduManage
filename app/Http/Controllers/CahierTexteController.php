<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class CahierTexteController extends Controller
{
    /**
     * Vérifier l'établissement de l'utilisateur connecté.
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
     * Page principale du cahier de texte.
     */
    public function index()
    {
        $this->ecoleId();

        return view('cahier.index');
    }

    /**
     * Page de création d'une entrée du cahier.
     */
    public function create()
    {
        $this->ecoleId();

        return view('cahier.create');
    }
}