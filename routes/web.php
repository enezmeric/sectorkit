<?php

use App\Admin\ContentTypes;
use App\Admin\SettingGroups;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Site;
use App\Support\Locales;
use Illuminate\Support\Facades\Route;

Route::get('/', [Site\HomeController::class, 'redirect'])->name('root');
Route::get('/sitemap.xml', [Site\SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [Site\SeoController::class, 'robots'])->name('robots');
Route::get('/llms.txt', [Site\SeoController::class, 'llms'])->name('llms');
Route::get('/brand.css', Site\BrandController::class)->name('brand');

/*
| Public pages, registered once per language: /en/services, /tr/hizmetler ...
| Use the lroute() helper to link to them.
*/
foreach (Locales::codes() as $locale) {
    $segment = fn (string $key) => Locales::segment($locale, $key);

    Route::prefix($locale)->name("{$locale}.")->middleware("locale:{$locale}")->group(function () use ($segment) {
        Route::get('/', [Site\HomeController::class, 'show'])->name('home');

        Route::get($segment('services'), [Site\ServiceController::class, 'index'])->name('services.index');
        Route::get($segment('services').'/{slug}', [Site\ServiceController::class, 'show'])->name('services.show');

        Route::get($segment('team'), [Site\TeamController::class, 'index'])->name('team.index');
        Route::get($segment('team').'/{slug}', [Site\TeamController::class, 'show'])->name('team.show');

        Route::get($segment('posts'), [Site\PostController::class, 'index'])->name('posts.index');
        Route::get($segment('posts').'/{slug}', [Site\PostController::class, 'show'])->name('posts.show');

        Route::get($segment('contact'), [Site\ContactController::class, 'create'])->name('contact');
        Route::post($segment('contact'), [Site\ContactController::class, 'store'])->middleware('throttle:forms')->name('contact.store');

        Route::get($segment('appointment'), [Site\AppointmentController::class, 'create'])->name('appointment');
        Route::post($segment('appointment'), [Site\AppointmentController::class, 'store'])->middleware('throttle:forms')->name('appointment.store');
        Route::get($segment('appointment').'/{appointment:reference}', [Site\AppointmentController::class, 'show'])
            ->middleware('throttle:60,1')->name('appointment.show');

        // Download the appointment as a calendar file.
        Route::get($segment('appointment').'/{appointment:reference}/calendar.ics', [Site\AppointmentController::class, 'calendar'])
            ->middleware('throttle:60,1')->name('appointment.calendar');

        Route::get($segment('quote'), [Site\QuoteController::class, 'create'])->name('quote');
        Route::post($segment('quote'), [Site\QuoteController::class, 'store'])->middleware('throttle:forms')->name('quote.store');

        // Keep last: free pages such as /en/privacy.
        Route::get('{slug}', [Site\PageController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('pages.show');
    });
}

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\SessionController::class, 'create'])->name('login');
        Route::post('login', [Admin\SessionController::class, 'store'])->middleware('throttle:login');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [Admin\SessionController::class, 'destroy'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::get('appointments', [Admin\AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('appointments/{appointment}', [Admin\AppointmentController::class, 'show'])->name('appointments.show');
        Route::patch('appointments/{appointment}', [Admin\AppointmentController::class, 'update'])->name('appointments.update');
        Route::delete('appointments/{appointment}', [Admin\AppointmentController::class, 'destroy'])->name('appointments.destroy');

        Route::get('quotes', [Admin\QuoteController::class, 'index'])->name('quotes.index');
        Route::get('quotes/{quote}', [Admin\QuoteController::class, 'show'])->name('quotes.show');
        Route::put('quotes/{quote}/offer', [Admin\QuoteController::class, 'offer'])->name('quotes.offer');
        Route::patch('quotes/{quote}', [Admin\QuoteController::class, 'update'])->name('quotes.update');
        Route::delete('quotes/{quote}', [Admin\QuoteController::class, 'destroy'])->name('quotes.destroy');

        Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
        Route::delete('messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('schedule', [Admin\ScheduleController::class, 'edit'])->name('schedule');
        Route::put('schedule', [Admin\ScheduleController::class, 'update'])->name('schedule.update');
        Route::post('schedule/closures', [Admin\ScheduleController::class, 'storeClosure'])->name('closures.store');
        Route::delete('schedule/closures/{closure}', [Admin\ScheduleController::class, 'destroyClosure'])->name('closures.destroy');

        Route::prefix('settings/{group}')->whereIn('group', array_keys(SettingGroups::all()))->name('settings.')->group(function () {
            Route::get('/', [Admin\SettingController::class, 'edit'])->name('edit');
            Route::put('/', [Admin\SettingController::class, 'update'])->name('update');
        });
        Route::redirect('settings', '/admin/settings/business')->name('settings');

        Route::get('local-search', Admin\LocalSearchController::class)->name('local-search');

        Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
        Route::post('users', [Admin\UserController::class, 'store'])->name('users.store');
        Route::delete('users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
        Route::get('account', [Admin\AccountController::class, 'edit'])->name('account');
        Route::put('account', [Admin\AccountController::class, 'update'])->name('account.update');

        Route::prefix('content/{type}')->whereIn('type', array_keys(ContentTypes::all()))->name('content.')->group(function () {
            Route::get('/', [Admin\ContentController::class, 'index'])->name('index');
            Route::get('create', [Admin\ContentController::class, 'create'])->name('create');
            Route::post('/', [Admin\ContentController::class, 'store'])->name('store');
            Route::get('{id}/edit', [Admin\ContentController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('{id}', [Admin\ContentController::class, 'update'])->whereNumber('id')->name('update');
            Route::patch('{id}/toggle', [Admin\ContentController::class, 'toggle'])->whereNumber('id')->name('toggle');
            Route::delete('{id}', [Admin\ContentController::class, 'destroy'])->whereNumber('id')->name('destroy');
        });
    });
});
