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

        $cats = collect(['Conférence', 'Forum', 'Formation', 'Séminaire', 'Réunion', 'Atelier', 'Activité culturelle', 'Journée portes ouvertes'])->map(fn ($n) => Category::firstOrCreate(['name' => $n]));
        $lieux = [
    ['Amphithéâtre ENSAJ', 'Route Ben Maachou', 400],
    ['Salle de conférence 1', 'ENSAJ', 120],
    ['Salle 212', 'ENSAJ', 40],
    ['CIMASI', 'ENSAJ', 80],
    ['Hall', 'ENSAJ', 300],
];
foreach ($lieux as [$nom, $adr, $cap]) {
    $venues[] = Venue::firstOrCreate(['name' => $nom], ['address' => $adr, 'city' => 'El Jadida', 'capacity' => $cap]);
}
$v = $venues[0];
        foreach ([['Conférence : Intelligence Artificielle et Avenir', 0], ['Forum Entreprises et Recrutement', 1], ['Workshop Cybersécurité', 5], ['Séminaire Entrepreneuriat et Innovation', 3]] as $i => [$t, $c]) {
            $e = Event::firstOrCreate(['title' => $t], ['organizer_id' => $org->id, 'venue_id' => $v->id, 'category_id' => $cats[$c]->id,
                'description' => 'Rencontre ouverte aux étudiants, enseignants et professionnels.', 'start_date' => now()->addDays(10 + $i * 7), 'start_time' => '09:00', 'end_time' => '17:00',
                'registration_deadline' => now()->addDays(8 + $i * 7), 'capacity' => 100, 'status' => 'published']);
            if ($i < 2) Registration::firstOrCreate(['user_id' => $part->id, 'event_id' => $e->id]);
        }
    }
}
