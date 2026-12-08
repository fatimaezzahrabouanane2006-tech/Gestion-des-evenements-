# MonEvenement : installation (HTML, CSS, JavaScript, PHP, Laravel uniquement)

Aucun paquet externe : pas de Tailwind, Breeze, Spatie, Chart.js, DomPDF ni npm. Le style est dans `public/css/monevenement.css`, les graphiques dans `public/js/charts.js`.

```bash
composer create-project laravel/laravel monevenement && cd monevenement
```
Copier le contenu de ce dossier dans le projet en **remplaçant** les fichiers existants (`routes/web.php`, `bootstrap/app.php`, `app/Models/User.php`, `app/Providers/AppServiceProvider.php`, `database/seeders/DatabaseSeeder.php`), puis configurer MySQL dans `.env` :
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Comptes de démonstration (mot de passe `ChangeMoi#2026`, à changer) : admin@, organisateur@, participant@monevenement.test

Rôles : colonne `users.role` (admin, organizer, participant) + middleware `RoleMiddleware`.
PDF des présences : page imprimable, bouton « Imprimer / Enregistrer en PDF » du navigateur.
Billet : code unique de 48 caractères (le QR Code image demanderait une bibliothèque ou un encodeur JS à écrire).
