<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Legal;
use App\Models\Order;

use App\Livewire\Auth\PhoneLogin;
use App\Http\Controllers\PaymentController;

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
use App\Livewire\Dashboard;
use App\Livewire\Course; // My Courses component
use App\Livewire\Students;


use App\Livewire\ReferEarnPage;

/*
|--------------------------------------------------------------------------
| Google Login
|--------------------------------------------------------------------------
*/

Route::get('/auth/google', function () {
    return Socialite::driver('google')->stateless()->redirect();
})->name('google.login');

Route::get('/auth/google/callback', function () {

    $googleUser = Socialite::driver('google')->stateless()->user();

    $avatar = str_replace('=s96-c', '=s400-c', $googleUser->getAvatar());

    $user = User::updateOrCreate(
        ['email' => $googleUser->getEmail()],
        [
            'name' => $googleUser->getName(),
            'google_id' => $googleUser->getId(),
            'avatar' => $avatar,
            'password' => bcrypt('dummy123'),
        ]
    );

    Auth::login($user);

    return redirect('/');
});


/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::post('/payment-success', [PaymentController::class, 'success'])
    ->name('payment.success');
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->middleware('auth')->name('logout');


/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/

Route::get('/', HomePage::class);

Route::get('/placements', PlacementPage::class);

Route::get('/contact', ContactPage::class)->name('contact');

Route::get('/blogs', BlogsPage::class)->name('blogs.index');

Route::get('/blogs/{slug}', BlogDetail::class)->name('blogs.show');

Route::get('/courses', CoursesPage::class)->name('courses');

Route::get('/courses/{slug}', CourseDetailPage::class)->name('course.show');

Route::get('/about', AboutPage::class);



Route::get('/refer-earn', ReferEarnPage::class)->name('refer.earn');

/*
|--------------------------------------------------------------------------
| Protected Pages (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', Profile::class)->name('profile');

    Route::get('/dashboard', function () {
        return "ht";
    })->name('dashboard');

    Route::get('/my-courses', Course::class)->name('my.courses');

    Route::get('/students', function () {
        return "ht";
    })->name('students');

    Route::get('/checkout/{course:slug}', CheckoutPage::class)
        ->name('checkout');
});

/*
|--------------------------------------------------------------------------
| Phone OTP Login
|--------------------------------------------------------------------------
*/


Route::get('/login-phone', PhoneLogin::class)
    ->name('phone.login');
Route::post('/send-otp', [App\Http\Controllers\OtpController::class, 'sendOtp'])
    ->name('send.otp');

Route::post('/verify-otp', [App\Http\Controllers\OtpController::class, 'verifyOtp'])
    ->name('verify.otp');

/*
|--------------------------------------------------------------------------
| Payment Success
|--------------------------------------------------------------------------
*/

Route::post('/payment-success', function (Illuminate\Http\Request $request) {

    if (!Auth::check()) {
        return response()->json(['success' => false, 'message' => 'User not logged in']);
    }

    $order = Order::where('razorpay_order_id', $request->order_id)->first();

    if (!$order) {
        return response()->json(['success' => false, 'message' => 'Order not found']);
    }

    $order->update([
        'user_id' => Auth::id(),
        'payment_id' => $request->payment_id,
        'status' => 'success'
    ]);

    return response()->json(['success' => true]);
})->name('payment.success');
Route::get('/thank-you', \App\Livewire\Thankyou::class)
    ->name('thankyou');


/*
|--------------------------------------------------------------------------
| Purchase Page (Login Required)
|--------------------------------------------------------------------------
*/

Route::get('/courses/{slug}/buy', function ($slug) {
    return view('courses.buy', compact('slug'));
})->middleware('auth')->name('course.buy');


/*
|--------------------------------------------------------------------------
| Legal Pages (Dynamic)
|--------------------------------------------------------------------------
*/

Route::get('/legal/{slug}', function ($slug) {
    $legal = Legal::where('slug', $slug)->firstOrFail();
    return view('legal.show', compact('legal'));
})->name('legal.show');
