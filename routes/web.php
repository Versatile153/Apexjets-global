<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\UserProfileController;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\HotelController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/privacy/digital', function () {
    return view('privacy');
});


Route::get('/projects/shareplus', function () {
    return view('projects');
});

Route::get('/add/shareplus', function () {
    return view('add');
});

Route::get('/partner/shareplus', function () {
    return view('partner');
});
Route::get('/request/shareplus', function () {
    return view('request');
});
Route::get('/impact/shareplus', function () {
    return view('impact');
});

Route::get('/category/shareplus', function () {
    return view('cat');
});

Route::get('/listins/shareplus', function () {
    return view('surplus');
});

Route::get('/terms/digital', function () {
    return view('terms');
});


Route::get('/cele', function () {
    return view('terms');
});
Route::get('/about/digital', function () {
    return view('about');
});

Route::get('/faqs/digital', function () {
    return view('faq');
});

Route::get('/contact/digital', function () {
    return view('contact');
})->name('contact.digital');

Route::get('/blog/digital', function () {
    return view('blog');
})->name('blog.digital');


Auth::routes([
    'verify'=>true
]);


Route::get('/social-media', [PagesController::class, 'socialMedia'])->name('social.media');
Route::get('/instapadi/ai', [PagesController::class, 'ai'])->name('social.ai');
Route::get('/instapadi/agency', [PagesController::class, 'agency'])->name('social.agency');
Route::get('/digital/products', [PagesController::class, 'brand'])->name('social.brand');

Route::get('/instapadi/multi', [PagesController::class, 'multi'])->name('social.multi');

Route::get('/instapadi/review', [PagesController::class, 'review'])->name('social.review');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware(['verified']);



Route::middleware(['auth'])->group(function () {
    Route::get('/instapadi/profile', [UserProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/create', [UserProfileController::class, 'create'])->name('profile.create');
    Route::post('/profile', [UserProfileController::class, 'store'])->name('profile.store');
    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    // Route for deleting the logged-in user's account
    Route::get('/delete', [UserProfileController::class, 'delete'])->name('delete');
Route::delete('/delete-account', [UserProfileController::class, 'destroy'])->name('account.delete');

});




Route::get('/random-alert', function() {
    // Fetch a random alert from the database using DB query builder
    $alert = DB::table('alerts')
        ->inRandomOrder()
        ->first();

    // Return the alert data as JSON
    return response()->json($alert);
});




Route::middleware('auth')->group(function () {
    Route::get('/products/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/products', [ProductController::class, 'store'])->name('product.store');
});


Route::middleware('auth')->group(function () {
    Route::get('/deposit', [DepositController::class, 'create'])->name('deposit.create');
      Route::get('/deposit/proof', [DepositController::class, 'proof'])->name('deposit.proof');
     Route::get('/mydeposits', [DepositController::class, 'index'])->name('deposit.index');
    Route::post('/deposit', [DepositController::class, 'store'])->name('deposit.store');
        Route::post('/proof', [DepositController::class, 'prove'])->name('proof');
});



Route::get('/flightpage', [FlightController::class, 'flightpage']);
Route::get('/flights', [FlightController::class, 'searchFlights']);


Route::get('/withdraw', [WithdrawalController::class, 'showForm'])->name('withdraw.form');
Route::post('/withdraw', [WithdrawalController::class, 'submitWithdrawalRequest'])->name('withdraw.submit');




// for charter
Route::get('/booking', [BookingController::class, 'showSearchForm'])->name('booking.search');
Route::post('/booking/apex', [BookingController::class, 'search'])->name('booking.search.results');



//get route for hotel and flight booking

Route::get('/booking/flight', [BookingController::class, 'flightform'])->name('booking.flight');
Route::get('/booking/comeback', [BookingController::class, 'comeback'])->name('booking.comeback');
Route::get('/booking/hotel', [BookingController::class, 'hotel'])->name('booking.hotel');

Route::post('/flightstore', [FlightController::class, 'store'])->name('booking.flight');
Route::post('/bookings', [BookingController::class, 'storebookings'])->name('booking.store');
Route::post('/search/hotels', [BookingController::class, 'searchHotels'])->name('booking.search.hotels');
Route::get('/search/users', [BookingController::class, 'user'])->name('bookings.user');


Route::post('/book-flight/charter', [FlightController::class, 'bookFlight'])->name('flightsapex');



// booking flight

Route::post('/book-flight', [FlightController::class, 'sendFlightQuote'])->name('book.flight');

Route::get('/bookingnew', [BookingController::class, 'bookingnew'])->name('booking.results');




// routes/api.php


Route::post('/fetch-hotels', [HotelController::class, 'hotels']);

Route::get('/fetch', [HotelController::class, 'fetch']);


Route::get('/suggest-cities', [HotelController::class, 'suggestCities']);




Route::post('/hotels', [HotelController::class, 'hotels'])->name('hotels.list');

Route::post('/book-hotel', [HotelController::class, 'bookHotel'])->name('hotels.book');





use App\Http\Controllers\AdminController;

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');



use Illuminate\Http\Request;


Route::get('/iata-search', function (Request $request) {
    $jsonPath = public_path('csvjson (1).json');

    // Check if file exists
    if (!File::exists($jsonPath)) {
        return response()->json(['error' => 'File not found'], 404);
    }

    // Read file contents
    $json = File::get($jsonPath);
    
    // Debugging: Check if JSON is empty
    if (empty($json)) {
        return response()->json(['error' => 'JSON file is empty'], 500);
    }

    // Decode JSON
    $data = json_decode($json, true);

    // Debugging: Check if decoding failed
    if ($data === null) {
        return response()->json(['error' => 'Invalid JSON format'], 500);
    }

    // Get user query
    $query = $request->query('q', '');

    // Filter results
    $filtered = array_filter($data, function ($item) use ($query) {
        return stripos($item['city'] ?? '', $query) !== false || stripos($item['IATA'] ?? '', $query) !== false;
    });

    return response()->json(array_values($filtered));
});
