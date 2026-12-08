<?php
use App\Http\Controllers\{HomeController, DashboardController, EventController, RegistrationController, AttendanceController, AdminController, ProfileController, AuthController};
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/events', [HomeController::class, 'events'])->name('events.index');
Route::get('/events/{event}', [HomeController::class, 'show'])->name('events.show');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:participant')->prefix('participant')->name('participant.')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'participant'])->name('dashboard');
        Route::get('registrations', [RegistrationController::class, 'mine'])->name('registrations');
        Route::post('events/{event}/register', [RegistrationController::class, 'store'])->name('register');
        Route::delete('registrations/{registration}', [RegistrationController::class, 'cancel'])->name('cancel');
    });
});

foreach (['admin', 'organizer'] as $r) {
    Route::middleware(['auth', 'role:'.$r])->prefix($r)->name($r.'.')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'manage'])->name('dashboard');
        Route::resource('events', EventController::class)->except('show');
        Route::get('registrations', [RegistrationController::class, 'index'])->name('registrations');
        Route::get('registrations/export', [RegistrationController::class, 'export'])->name('registrations.export');
        Route::patch('registrations/{registration}/{action}', [RegistrationController::class, 'decide'])->whereIn('action', ['validate', 'refuse'])->name('registrations.decide');
        Route::get('attendances/{event}', [AttendanceController::class, 'show'])->name('attendances');
        Route::get('attendances/{event}/pdf', [AttendanceController::class, 'pdf'])->name('attendances.pdf');
        Route::post('attendances/{event}/scan', [AttendanceController::class, 'scan'])->name('attendances.scan');
        Route::post('attendances/mark/{registration}', [AttendanceController::class, 'mark'])->name('attendances.mark');
    });
}

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('users', [AdminController::class, 'users'])->name('users');
    Route::patch('users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    foreach (['venues', 'categories'] as $k) {
        Route::get($k, [AdminController::class, $k])->name($k);
        Route::post($k, [AdminController::class, 'store'.ucfirst($k)])->name($k.'.store');
        Route::delete($k.'/{id}', [AdminController::class, 'destroy'.ucfirst($k)])->name($k.'.destroy');
    }
});
