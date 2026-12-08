# MonEvenement

Plateforme web de gestion des événements universitaires et professionnels (conférences, forums, formations, séminaires, ateliers).

**Technologies :** HTML, CSS, JavaScript, PHP, Laravel, MySQL.

## Fonctionnalités
- Trois espaces : administrateur, organisateur, participant
- Catalogue public avec filtres
- Inscriptions avec validation et contrôle de la capacité
- Suivi des présences par code de billet
- Tableaux de bord avec statistiques et graphiques
- Export CSV et liste de présence imprimable

## Installation
1. `composer install`
2. Copier `.env.example` en `.env`, puis configurer MySQL
3. `php artisan key:generate`
4. `php artisan migrate --seed`
5. `php artisan storage:link`
6. `php artisan serve`

## Comptes de démonstration
Créés par le seeder (voir `database/seeders/DatabaseSeeder.php`).
