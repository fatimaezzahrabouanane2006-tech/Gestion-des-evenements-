<?php
namespace Database\Seeders;
use App\Models\{User, Category, Venue, Event, Registration};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $mk = fn ($n, $e, $r) => User::firstOrCreate(['email' => $e], ['name' => $n, 'password' => Hash::make('ChangeMoi#2026'), 'email_verified_at' => now(), 'is_active' => true, 'role' => $r]);
        $mk('Administrateur', 'admin@monevenement.test', 'admin');
        $org = $mk('Organisateur ENSAJ', 'organisateur@monevenement.test', 'organizer');
        $part = $mk('Participant Démo', 'participant@monevenement.test', 'participant');

        // Catégories : 0 Conférence, 1 Forum, 2 Formation, 3 Séminaire, 4 Réunion, 5 Atelier, 6 Activité culturelle, 7 Journée portes ouvertes
        $cats = collect(['Conférence', 'Forum', 'Formation', 'Séminaire', 'Réunion', 'Atelier', 'Activité culturelle', 'Journée portes ouvertes'])
            ->map(fn ($n) => Category::firstOrCreate(['name' => $n]));

        // Lieux : 0 Amphithéâtre, 1 Salle de conférence 1, 2 Salle 212, 3 CIMASI, 4 Hall
        $venues = collect([
            ['Amphithéâtre ENSAJ', 'Route Ben Maachou', 400],
            ['Salle de conférence 1', 'ENSAJ', 120],
            ['Salle 212', 'ENSAJ', 40],
            ['CIMASI', 'ENSAJ', 80],
            ['Hall', 'ENSAJ', 300],
        ])->map(fn ($l) => Venue::firstOrCreate(['name' => $l[0]], ['address' => $l[1], 'city' => 'El Jadida', 'capacity' => $l[2]]));

        // [titre, catégorie, lieu, jours à partir d'aujourd'hui, capacité, description]
        $evenements = [
            ['Conférence : Intelligence Artificielle et Avenir', 0, 0, 10, 100, 'Interventions de spécialistes et échanges avec les étudiants.'],
            ['Forum Entreprises et Recrutement', 1, 4, 17, 200, 'Rencontre entre étudiants, diplômés et recruteurs.'],
            ['Workshop Cybersécurité', 5, 1, 24, 60, 'Atelier pratique autour de la sécurité informatique.'],
            ['Séminaire Entrepreneuriat et Innovation', 3, 3, 31, 70, 'Échanges autour de la création de projets innovants.'],
            // AJOUTE TES ÉVÉNEMENTS ICI, sur le même modèle :
            // ['Titre de ton événement', 2, 2, 40, 30, 'Description.'],
        ];

        foreach ($evenements as $i => [$titre, $c, $l, $jours, $cap, $desc]) {
            $e = Event::firstOrCreate(['title' => $titre], [
                'organizer_id' => $org->id, 'venue_id' => $venues[$l]->id, 'category_id' => $cats[$c]->id,
                'description' => $desc, 'start_date' => now()->addDays($jours), 'start_time' => '09:00', 'end_time' => '17:00',
                'registration_deadline' => now()->addDays($jours - 2), 'capacity' => $cap, 'status' => 'published',
            ]);
            if ($i < 2) Registration::firstOrCreate(['user_id' => $part->id, 'event_id' => $e->id]);
        }
    }
}