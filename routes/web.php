<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Models\Order;

/*
|--------------------------------------------------------------------------
| LIVEWIRE PAGES
|--------------------------------------------------------------------------
*/

use App\Livewire\HomePage;
use App\Livewire\PlacementPage;
use App\Livewire\ContactPage;
use App\Livewire\BlogsPage;
use App\Livewire\BlogDetail;
use App\Livewire\CoursesPage;
use App\Livewire\CourseDetailPage;
use App\Livewire\AboutPage;
use App\Livewire\CheckoutPage;
use App\Livewire\Profile;
use App\Livewire\Course;
use App\Livewire\ReferEarnPage;
use App\Livewire\Thankyou;
use App\Livewire\Legal\Show;
use Filament\Pages\Dashboard;
use App\Http\Controllers\PaymentController;
use App\Livewire\JobOpeningsComingSoon;
/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', HomePage::class)->name('home');
Route::get('/home', HomePage::class)->name('home');



Route::get('/jobs-coming-soon', JobOpeningsComingSoon::class)
    ->name('jobs.coming.soon');

Route::get('/placements', PlacementPage::class)->name('placements');
Route::get('/contact', ContactPage::class)->name('contact');

Route::prefix('blogs')->group(function () {
    Route::get('/', BlogsPage::class)->name('blogs.index');
    Route::get('/{slug}', BlogDetail::class)->name('blogs.show');
});

Route::prefix('courses')->group(function () {
    Route::get('/', CoursesPage::class)->name('courses');
    Route::get('/{slug}', CourseDetailPage::class)->name('course.show');
});

Route::get('/about', AboutPage::class)->name('about');
Route::get('/refer-earn', ReferEarnPage::class)->name('refer.earn');

/*
|--------------------------------------------------------------------------
| LOGIN (MODAL TRIGGER)
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {

    if (auth()->check()) {
        return redirect()->route('home');
    }

    session()->flash('open_login', true);

    return redirect()->route('home'); // safer than back()

})->name('login');

/*
|--------------------------------------------------------------------------
| LEGAL PAGES
|--------------------------------------------------------------------------
*/

Route::get('/legal/{slug}', Show::class)->name('legal.show');

/*
|--------------------------------------------------------------------------
| AUTH PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::get('/profile', Profile::class)->name('profile');

    Route::get('/my-courses', Course::class)->name('my.courses');

    Route::get('/checkout/{course:slug}', CheckoutPage::class)
        ->name('checkout');

    Route::get('/thank-you', Thankyou::class)->name('thankyou');
    Route::get('/payment-success', \App\Livewire\PaymentSuccess::class);
    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', function () {

        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('home');
    })->name('logout');
});

/*
|--------------------------------------------------------------------------
| PAYMENT CALLBACK (SECURE)
|--------------------------------------------------------------------------
*/

Route::post('/payment-success', [PaymentController::class, 'success'])
    ->middleware('auth')
    ->name('payment.success');

/*
|--------------------------------------------------------------------------
| FALLBACK (404)
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
