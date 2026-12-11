<?php
namespace App\Http\Controllers;

use App\Models\EcoleSetting;
use App\Services\ImageStorageService;
use Illuminate\Http\Request;

class EcoleSettingController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté.
     */
    private function ecoleId(): int
    {
        $ecoleId = auth()->user()?->ecole_id;

        abort_if(
            ! $ecoleId,
            403,
            'Aucun établissement associé à ce compte.'
        );

        return (int) $ecoleId;
    }

    /**
     * Récupérer ou créer les paramètres de l'établissement.
     */
    private function obtenirParametres(): EcoleSetting
    {
        return EcoleSetting::firstOrCreate([
            'ecole_id' => $this->ecoleId(),
        ]);
    }

    /**
     * Afficher l'identité de l'établissement.
     */
    public function index()
    {
        $ecole = $this->obtenirParametres();

        return view('config.ecole-identite', compact('ecole'));
    }

    /**
     * Mettre à jour l'identité de l'établissement.
     */
    public function update(
        Request $request,
        ImageStorageService $imageStorage
    ) {
        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'nom_ecole'                    => [
                'nullable',
                'string',
                'max:255',
            ],

            'adresse'                      => [
                'nullable',
                'string',
                'max:255',
            ],

            'telephone'                    => [
                'nullable',
                'string',
                'max:50',
            ],

            'email'                        => [
                'nullable',
                'email',
                'max:255',
            ],

            'logo'                         => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ],

            'supprimer_logo'               => [
                'nullable',
                'boolean',
            ],

            'image_fond_contenu'           => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:4096',
            ],

            'supprimer_image_fond_contenu' => [
                'nullable',
                'boolean',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | RÉCUPÉRATION DES PARAMÈTRES DE CET ÉTABLISSEMENT
        |--------------------------------------------------------------------------
        */

        $ecole = EcoleSetting::firstOrCreate([
            'ecole_id' => $ecoleId,
        ]);

        $ancienLogo        = $ecole->logo;
        $ancienneImageFond = $ecole->image_fond_contenu;

        $nouveauLogo       = null;
        $nouvelleImageFond = null;

        try {
            /*
            |--------------------------------------------------------------------------
            | INFORMATIONS GÉNÉRALES
            |--------------------------------------------------------------------------
            */

            $ecole->nom_ecole = $validated['nom_ecole'] ?? null;
            $ecole->adresse   = $validated['adresse'] ?? null;
            $ecole->telephone = $validated['telephone'] ?? null;
            $ecole->email     = $validated['email'] ?? null;

            /*
            |--------------------------------------------------------------------------
            | LOGO DE L'ÉTABLISSEMENT
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('logo')) {
                $nouveauLogo = $imageStorage->store(
                    $request->file('logo'),
                    'ecole'
                );

                $ecole->logo = $nouveauLogo;

            } elseif ($request->boolean('supprimer_logo')) {
                $ecole->logo = null;
            }

            /*
            |--------------------------------------------------------------------------
            | IMAGE DE FOND
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('image_fond_contenu')) {
                $nouvelleImageFond = $imageStorage->store(
                    $request->file('image_fond_contenu'),
                    'ecole/fonds'
                );

                $ecole->image_fond_contenu = $nouvelleImageFond;

            } elseif ($request->boolean('supprimer_image_fond_contenu')) {
                $ecole->image_fond_contenu = null;
            }

            /*
            |--------------------------------------------------------------------------
            | SÉCURITÉ : CONSERVER L'APPARTENANCE À L'ÉTABLISSEMENT
            |--------------------------------------------------------------------------
            */

            $ecole->ecole_id = $ecoleId;

            $ecole->save();

        } catch (\Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | NETTOYER LES NOUVELLES IMAGES SI LA SAUVEGARDE ÉCHOUE
            |--------------------------------------------------------------------------
            */

            if ($nouveauLogo) {
                $imageStorage->delete($nouveauLogo);
            }

            if ($nouvelleImageFond) {
                $imageStorage->delete($nouvelleImageFond);
            }

            throw $e;
        }

        /*
        |--------------------------------------------------------------------------
        | SUPPRIMER LES ANCIENNES IMAGES APRÈS SAUVEGARDE
        |--------------------------------------------------------------------------
        */

        if ($ancienLogo && $ancienLogo !== $ecole->logo) {
            $imageStorage->delete($ancienLogo);
        }

        if (
            $ancienneImageFond &&
            $ancienneImageFond !== $ecole->image_fond_contenu
        ) {
            $imageStorage->delete($ancienneImageFond);
        }

        return redirect()
            ->route('config.ecole-identite')
            ->with(
                'success',
                "Les informations de l'établissement ont été mises à jour avec succès."
            );
    }
}