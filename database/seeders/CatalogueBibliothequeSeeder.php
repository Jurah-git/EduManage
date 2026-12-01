<?php

namespace Database\Seeders;

use App\Models\CategorieLivre;
use App\Models\Livre;
use Illuminate\Database\Seeder;

class CatalogueBibliothequeSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'malagasy' => CategorieLivre::firstOrCreate(
                ['nom' => 'Littérature malgache'],
                [
                    'description' => 'Romans, nouvelles, poésie, contes et théâtre malgaches.',
                    'actif' => true,
                ]
            ),

            'francais' => CategorieLivre::firstOrCreate(
                ['nom' => 'Littérature française'],
                [
                    'description' => 'Romans, poésie et théâtre de la littérature française.',
                    'actif' => true,
                ]
            ),

            'scolaire' => CategorieLivre::firstOrCreate(
                ['nom' => 'Manuels scolaires provisoires'],
                [
                    'description' => 'Références pédagogiques provisoires à compléter avec les titres exacts des manuels.',
                    'actif' => true,
                ]
            ),
        ];

        $ouvrages = [

            // ==========================================
            // 15 OUVRAGES MALGACHES
            // ==========================================

            [
                'categorie' => 'malagasy',
                'titre' => 'Fahavaratra',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => 'Tamberintany',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => 'Ny Zanako — Tome I',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => 'Ny Zanako — Tome II',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => 'Lohataona sy ririnina',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => 'Ramose',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => 'Lavakombarika',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Nouvelle',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => 'Salohy',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Poésie',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => 'Ari-tory',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Poésie',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => "Pitik'onja",
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Poésie',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => 'Velanangano',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Théâtre',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => 'Ravahiny',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Conte',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => 'Rampandova nitady fahanginana',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Conte',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => 'Ilandivola',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Conte',
            ],
            [
                'categorie' => 'malagasy',
                'titre' => 'Izay nahatonga ny tany ho boribory',
                'auteur' => 'Clarisse Andriamampandry-Ratsifandrihamanana',
                'langue' => 'Malagasy',
                'type_ouvrage' => 'Conte',
            ],

            // ==========================================
            // 15 CLASSIQUES FRANCAIS
            // ==========================================

            [
                'categorie' => 'francais',
                'titre' => 'Les Misérables',
                'auteur' => 'Victor Hugo',
                'langue' => 'Français',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'francais',
                'titre' => 'Notre-Dame de Paris',
                'auteur' => 'Victor Hugo',
                'langue' => 'Français',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'francais',
                'titre' => 'Le Comte de Monte-Cristo',
                'auteur' => 'Alexandre Dumas',
                'langue' => 'Français',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'francais',
                'titre' => 'Les Trois Mousquetaires',
                'auteur' => 'Alexandre Dumas',
                'langue' => 'Français',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'francais',
                'titre' => 'Madame Bovary',
                'auteur' => 'Gustave Flaubert',
                'langue' => 'Français',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'francais',
                'titre' => 'Le Père Goriot',
                'auteur' => 'Honoré de Balzac',
                'langue' => 'Français',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'francais',
                'titre' => 'Germinal',
                'auteur' => 'Émile Zola',
                'langue' => 'Français',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'francais',
                'titre' => 'Le Tour du monde en quatre-vingts jours',
                'auteur' => 'Jules Verne',
                'langue' => 'Français',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'francais',
                'titre' => 'Vingt mille lieues sous les mers',
                'auteur' => 'Jules Verne',
                'langue' => 'Français',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'francais',
                'titre' => 'Candide',
                'auteur' => 'Voltaire',
                'langue' => 'Français',
                'type_ouvrage' => 'Roman',
            ],
            [
                'categorie' => 'francais',
                'titre' => 'Le Cid',
                'auteur' => 'Pierre Corneille',
                'langue' => 'Français',
                'type_ouvrage' => 'Théâtre',
            ],
            [
                'categorie' => 'francais',
                'titre' => 'Le Malade imaginaire',
                'auteur' => 'Molière',
                'langue' => 'Français',
                'type_ouvrage' => 'Théâtre',
            ],
            [
                'categorie' => 'francais',
                'titre' => "L'Avare",
                'auteur' => 'Molière',
                'langue' => 'Français',
                'type_ouvrage' => 'Théâtre',
            ],
            [
                'categorie' => 'francais',
                'titre' => 'Les Fleurs du mal',
                'auteur' => 'Charles Baudelaire',
                'langue' => 'Français',
                'type_ouvrage' => 'Poésie',
            ],
            [
                'categorie' => 'francais',
                'titre' => 'Le Rouge et le Noir',
                'auteur' => 'Stendhal',
                'langue' => 'Français',
                'type_ouvrage' => 'Roman',
            ],

            // ==========================================
            // 30 REFERENCES SCOLAIRES PROVISOIRES
            // ==========================================

            // 6e : 5 références
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Mathématiques — 6e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Mathématiques',
                'niveau' => '6e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Français — 6e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Français',
                'niveau' => '6e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Histoire-Géographie — 6e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Histoire-Géographie',
                'niveau' => '6e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — SVT — 6e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'SVT',
                'niveau' => '6e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Anglais — 6e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Anglais',
                'matiere' => 'Anglais',
                'niveau' => '6e',
            ],

            // 5e : 4 références
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Mathématiques — 5e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Mathématiques',
                'niveau' => '5e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Français — 5e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Français',
                'niveau' => '5e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Histoire-Géographie — 5e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Histoire-Géographie',
                'niveau' => '5e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Physique-Chimie — 5e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Physique-Chimie',
                'niveau' => '5e',
            ],

            // 4e : 4 références
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Mathématiques — 4e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Mathématiques',
                'niveau' => '4e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Français — 4e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Français',
                'niveau' => '4e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Physique-Chimie — 4e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Physique-Chimie',
                'niveau' => '4e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — SVT — 4e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'SVT',
                'niveau' => '4e',
            ],

            // 3e : 5 références
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Mathématiques — 3e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Mathématiques',
                'niveau' => '3e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Français — 3e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Français',
                'niveau' => '3e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Histoire-Géographie — 3e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Histoire-Géographie',
                'niveau' => '3e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Physique-Chimie — 3e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Physique-Chimie',
                'niveau' => '3e',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — SVT — 3e',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'SVT',
                'niveau' => '3e',
            ],

            // Seconde : 4 références
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Mathématiques — Seconde',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Mathématiques',
                'niveau' => 'Seconde',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Français — Seconde',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Français',
                'niveau' => 'Seconde',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Histoire-Géographie — Seconde',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Histoire-Géographie',
                'niveau' => 'Seconde',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Physique-Chimie — Seconde',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Physique-Chimie',
                'niveau' => 'Seconde',
            ],

            // Première : 4 références
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Mathématiques — Première',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Mathématiques',
                'niveau' => 'Première',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Français — Première',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Français',
                'niveau' => 'Première',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — SVT — Première',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'SVT',
                'niveau' => 'Première',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Physique-Chimie — Première',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Physique-Chimie',
                'niveau' => 'Première',
            ],

            // Terminale : 4 références
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Mathématiques — Terminale',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Mathématiques',
                'niveau' => 'Terminale',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Philosophie — Terminale',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Philosophie',
                'niveau' => 'Terminale',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — SVT — Terminale',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'SVT',
                'niveau' => 'Terminale',
            ],
            [
                'categorie' => 'scolaire',
                'titre' => 'Référence scolaire à compléter — Physique-Chimie — Terminale',
                'auteur' => 'Référence pédagogique à compléter',
                'langue' => 'Français',
                'matiere' => 'Physique-Chimie',
                'niveau' => 'Terminale',
            ],
        ];

        $ajoutes = 0;
        $dejaPresents = 0;

        foreach ($ouvrages as $ouvrage) {
            $categorie = $categories[$ouvrage['categorie']];
            unset($ouvrage['categorie']);

            $donnees = array_merge([
                'categorie_id' => $categorie->id,
                'matiere' => null,
                'niveau' => null,
                'description' => 'Référence de catalogue. Édition physique et détails bibliographiques à vérifier.',
                'isbn' => null,
                'editeur' => null,
                'annee_publication' => null,
                'emplacement' => null,
                'quantite_totale' => 0,
                'quantite_disponible' => 0,
                'actif' => true,
            ], $ouvrage);

            $livre = Livre::firstOrCreate(
                [
                    'titre' => $donnees['titre'],
                    'auteur' => $donnees['auteur'],
                ],
                $donnees
            );

            if ($livre->wasRecentlyCreated) {
                $ajoutes++;
            } else {
                $dejaPresents++;
            }
        }

        echo PHP_EOL;
        echo "Catalogue bibliothèque traité." . PHP_EOL;
        echo "Nouvelles fiches ajoutées : {$ajoutes}" . PHP_EOL;
        echo "Fiches déjà présentes, laissées intactes : {$dejaPresents}" . PHP_EOL;
        echo "Total de références prévues : " . count($ouvrages) . PHP_EOL;
    }
}