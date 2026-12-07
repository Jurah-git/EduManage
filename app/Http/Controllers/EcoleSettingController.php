<?php
namespace App\Http\Controllers;

use App\Models\EcoleSetting;
use App\Services\ImageStorageService;
use Illuminate\Http\Request;

class EcoleSettingController extends Controller
{
    public function index()
    {
        $ecole = EcoleSetting::first();

        return view('config.ecole-identite', compact('ecole'));
    }

    public function update(
        Request $request,
        ImageStorageService $imageStorage
    ) {
        $request->validate([
            'nom_ecole'                    => 'nullable|string|max:255',
            'adresse'                      => 'nullable|string|max:255',
            'telephone'                    => 'nullable|string|max:50',
            'email'                        => 'nullable|email|max:255',

            'logo'                         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'supprimer_logo'               => 'nullable|boolean',

            'image_fond_contenu'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'supprimer_image_fond_contenu' => 'nullable|boolean',
        ]);

        $ecole = EcoleSetting::firstOrCreate([]);

        $ancienLogo = $ecole->logo;
        $ancienneImageFond = $ecole->image_fond_contenu;

        $nouveauLogo = null;
        $nouvelleImageFond = null;

        try {
            $ecole->nom_ecole = $request->nom_ecole;
            $ecole->adresse   = $request->adresse;
            $ecole->telephone = $request->telephone;
            $ecole->email     = $request->email;

            // LOGO
            if ($request->hasFile('logo')) {
                $nouveauLogo = $imageStorage->store(
                    $request->file('logo'),
                    'ecole'
                );

                $ecole->logo = $nouveauLogo;

            } elseif ($request->boolean('supprimer_logo')) {
                $ecole->logo = null;
            }

            // IMAGE DE FOND
            if ($request->hasFile('image_fond_contenu')) {
                $nouvelleImageFond = $imageStorage->store(
                    $request->file('image_fond_contenu'),
                    'ecole/fonds'
                );

                $ecole->image_fond_contenu = $nouvelleImageFond;

            } elseif ($request->boolean('supprimer_image_fond_contenu')) {
                $ecole->image_fond_contenu = null;
            }

            $ecole->save();

        } catch (\Throwable $e) {
            // Nettoyage des nouvelles images si la sauvegarde échoue.
            if ($nouveauLogo) {
                $imageStorage->delete($nouveauLogo);
            }

            if ($nouvelleImageFond) {
                $imageStorage->delete($nouvelleImageFond);
            }

            throw $e;
        }

        // Supprimer les anciennes images seulement après sauvegarde réussie.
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
                "Les informations de l'école ont été mises à jour avec succès."
            );
    }
}