<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ShiftController;
use App\Models\Shift;
use Illuminate\Support\Facades\Route;

// Main pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/om-foreningen', [PageController::class, 'omForeningen'])->name('om-foreningen');
Route::get('/kalender', [PageController::class, 'kalender'])->name('kalender');
Route::get('/kontakt', [PageController::class, 'kontakt'])->name('kontakt');
Route::get('/klubdragt', [PageController::class, 'klubdragt'])->name('klubdragt');
Route::get('/sponsorer', [PageController::class, 'sponsorer'])->name('sponsorer');
Route::get('/dokumenter', [PageController::class, 'dokumenter'])->name('dokumenter');

// Redirects
Route::redirect('/komglad', '/tilmeldinger/proevetraening');
Route::redirect('/mosefesten', '/udvalg/mosefesten');

// Conventus embed proxy (same-origin iframe for auto-resize)
Route::get('/conventus-embed/{page}', [PageController::class, 'conventusEmbed'])->name('conventus-embed');
Route::get('/conventus-embed-billet/mosefesten', [PageController::class, 'mosefestenBilletEmbed'])->name('conventus-embed-billet-mosefesten');

// Tilmeldinger
Route::prefix('tilmeldinger')->name('tilmeldinger.')->group(function () {
    Route::get('/', [PageController::class, 'tilmeldingIndex'])->name('index');
    Route::get('/proevetraening', fn () => app(PageController::class)->tilmelding('Proevetraening'))->name('proevetraening');
    Route::get('/badminton', fn () => app(PageController::class)->tilmelding('Badminton'))->name('badminton');
    Route::get('/fodbold', fn () => app(PageController::class)->tilmelding('Fodbold'))->name('fodbold');
    Route::get('/gymnastik', fn () => app(PageController::class)->tilmelding('Gymnastik'))->name('gymnastik');
    Route::get('/haandbold', fn () => app(PageController::class)->tilmelding('Haandbold'))->name('haandbold');
    Route::get('/esport', fn () => app(PageController::class)->tilmelding('Esport'))->name('esport');
    Route::get('/floorball', fn () => app(PageController::class)->tilmelding('Floorball'))->name('floorball');
    Route::get('/dart', fn () => app(PageController::class)->tilmelding('Dart'))->name('dart');
    Route::get('/padel', fn () => app(PageController::class)->tilmelding('Padel'))->name('padel');
    Route::get('/padel/vilkaar', fn () => app(PageController::class)->tilmelding('PadelVilkaar'))->name('padel-vilkaar');
    Route::get('/familiemedlemskab', fn () => app(PageController::class)->tilmelding('Familiemedlemskab'))->name('familiemedlemskab');
    Route::get('/ungdomsklub', fn () => app(PageController::class)->tilmelding('Ungdomsklub'))->name('ungdomsklub');

    Route::get('/oevrige-hold', fn () => app(PageController::class)->tilmelding('OevrigeHold'))->name('oevrige-hold');
    Route::get('/mosefesten', fn () => app(ShiftController::class)->publicIndex('mosefesten', 'Tilmeldinger/Mosefesten'))->name('mosefesten');
    Route::post('/mosefesten/{shift}/claim', [ShiftController::class, 'claim'])->name('mosefesten.claim')->middleware('throttle:10,1');
    Route::get('/julehop', fn () => app(ShiftController::class)->publicIndex('julehop', 'Tilmeldinger/Julehop', showFull: true, fullNames: true))->name('julehop');
    Route::post('/julehop/{shift}/claim', [ShiftController::class, 'claim'])->name('julehop.claim')->middleware('throttle:10,1');
    Route::get('/login', fn () => inertia('Tilmeldinger/Login'))->name('conventus-login');
});

// Udvalg
Route::prefix('udvalg')->name('udvalg.')->group(function () {
    Route::get('/moselobet', fn () => app(PageController::class)->udvalgPage('Moselobet'))->name('moselobet');
    Route::get('/biersted-nyt', fn () => app(PageController::class)->udvalgPage('BierstedNyt'))->name('biersted-nyt');
    Route::get('/tuen', fn () => app(PageController::class)->udvalgPage('Tuen'))->name('tuen');
    Route::get('/eventudvalget', fn () => app(PageController::class)->udvalgPage('Kulturudvalget'))->name('eventudvalget');
    Route::get('/hjaelperbank', fn () => app(PageController::class)->udvalgPage('Hjaelperbank'))->name('hjaelperbank');
    Route::get('/booking', fn () => app(PageController::class)->udvalgPage('Booking'))->name('booking');
    Route::get('/mosefesten', fn () => app(PageController::class)->udvalgPage('Mosefesten'))->name('mosefesten');
});

Route::get('/moseloebet', fn () => app(PageController::class)->udvalgPage('Moselobet'))->name('moselobet');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => inertia('Dashboard', [
        'shifts' => app(ShiftController::class)->dashboardShifts(),
        'publicEvents' => collect(Shift::EVENTS)->mapWithKeys(fn ($e) => [$e => ShiftController::isPublic($e)]),
    ]))->name('dashboard');

    Route::get('/dashboard/vagt-guide', fn () => inertia('VagtGuide'))->name('dashboard.vagt-guide');
    Route::post('/dashboard/toggle-visibility/{event}', [ShiftController::class, 'toggleVisibility'])->name('dashboard.toggle-visibility');
    Route::post('/shifts', [ShiftController::class, 'store'])->name('shifts.store');
    Route::put('/shifts/group/{groupId}', [ShiftController::class, 'updateGroup'])->name('shifts.update-group');
    Route::delete('/shifts/{shift}/claim', [ShiftController::class, 'unclaim'])->name('shifts.unclaim');
    Route::delete('/shifts/{shift}', [ShiftController::class, 'destroy'])->name('shifts.destroy');
});
