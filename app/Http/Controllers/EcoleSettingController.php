<?php
namespace App\Http\Controllers;

use App\Models\EcoleSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EcoleSettingController extends Controller
{
    public function index()
    {
        $ecole = EcoleSetting::first();

        return view('config.ecole-identite', compact('ecole'));
    }

    public function update(Request $request)
    {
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

        $ecole->nom_ecole = $request->nom_ecole;
        $ecole->adresse   = $request->adresse;
        $ecole->telephone = $request->telephone;
        $ecole->email     = $request->email;

        // LOGO : remplacement ou suppression
        $ancienLogo = $ecole->logo;

        if ($request->hasFile('logo')) {
            $nouveauLogo = $request->file('logo')->store('ecole', 'public');

            if ($nouveauLogo) {
                $ecole->logo = $nouveauLogo;
            }
        } elseif ($request->boolean('supprimer_logo')) {
            $ecole->logo = null;
        }

        // IMAGE DE FOND : remplacement ou suppression
        $ancienneImageFond = $ecole->image_fond_contenu;

        if ($request->hasFile('image_fond_contenu')) {
            $nouvelleImageFond = $request->file('image_fond_contenu')
                ->store('ecole/fonds', 'public');

            if ($nouvelleImageFond) {
                $ecole->image_fond_contenu = $nouvelleImageFond;
            }
        } elseif ($request->boolean('supprimer_image_fond_contenu')) {
            $ecole->image_fond_contenu = null;
        }

        $ecole->save();

        // Supprimer les anciens fichiers seulement après l'enregistrement
        if (
            $ancienLogo &&
            $ancienLogo !== $ecole->logo &&
            Storage::disk('public')->exists($ancienLogo)
        ) {
            Storage::disk('public')->delete($ancienLogo);
        }

        if (
            $ancienneImageFond &&
            $ancienneImageFond !== $ecole->image_fond_contenu &&
            Storage::disk('public')->exists($ancienneImageFond)
        ) {
            Storage::disk('public')->delete($ancienneImageFond);
        }

        return redirect()
            ->route('config.ecole-identite')
            ->with('success', "Les informations de l'école ont été mises à jour avec succès.");
    }
}