<?php

namespace Database\Seeders;

use App\Models\Award;
use Illuminate\Database\Seeder;

class AwardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $awards = [
            [
                'title' => '1er Prix Hackathon IA 2024',
                'description' => 'Développement d\'une application de classification automatique d\'images utilisant le Deep Learning pour détecter du contenu violent.',
                'organization' => 'ENSPY Tech Challenge',
                'type' => 'hackathon',
                'awarded_at' => '2024-03-15',
                'location' => 'Yaoundé, Cameroun',
                'url' => null,
                'order' => 1,
                'is_featured' => true,
            ],
            [
                'title' => '2ème Prix Concours Projets 8 Mars',
                'description' => 'Modèle de classification automatique des vidéos et des images à caractère violent utilisant le Deep Learning.',
                'organization' => 'Concours National',
                'type' => 'competition',
                'awarded_at' => '2023-03-08',
                'location' => 'Yaoundé, Cameroun',
                'url' => null,
                'order' => 2,
                'is_featured' => true,
            ],
            [
                'title' => 'Certification Laravel Advanced',
                'description' => 'Certification avancée en développement Laravel couvrant les architectures complexes, les tests et les bonnes pratiques.',
                'organization' => 'Laravel Academy',
                'type' => 'certification',
                'awarded_at' => '2024-06-20',
                'location' => null,
                'url' => 'https://laravel.com',
                'order' => 3,
                'is_featured' => false,
            ],
            [
                'title' => 'Participant Hackathon MLH',
                'description' => 'Participation au Major League Hacking avec développement d\'une application web innovante en 48h.',
                'organization' => 'Major League Hacking',
                'type' => 'hackathon',
                'awarded_at' => '2023-11-10',
                'location' => 'En ligne',
                'url' => 'https://mlh.io',
                'order' => 4,
                'is_featured' => false,
            ],
            [
                'title' => 'Prix d\'Excellence Académique',
                'description' => 'Reconnaissance pour les résultats exceptionnels en informatique et génie logiciel.',
                'organization' => 'ENSPY',
                'type' => 'prize',
                'awarded_at' => '2023-07-01',
                'location' => 'Yaoundé, Cameroun',
                'url' => null,
                'order' => 5,
                'is_featured' => false,
            ],
        ];

        foreach ($awards as $award) {
            Award::create($award);
        }
    }
}
