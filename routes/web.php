<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\signal;
use App\Models\Teacher;
use App\Http\Controllers\SignalController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StripeController;

Route::resource('signals', SignalController::class);
   

    // Route::resource('posts', \App\Http\Controllers\PostController::class);
    Route::resource('teachers', TeacherController::class);
// Route::get('/signal', [TeacherController::class, 'signalPage'])->name('signal.page');

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('index');
});

Route::get('/signals/edit/{id}', [SignalController::class, 'edit'])->name('signals.edit');
Route::delete('/signals/destroy/{id}', [SignalController::class, 'destroy'])->name('signals.destroy');

Route::get('/aboutus', function () {
    return view('aboutus');  
})->name('about');

Route::get('/services', function () {
    return view('services');  
})->name('services');

Route::get('/contact', function () {
    return view('contact');  
})->name('contact');

Route::get('/signal', function () {
    $signals = Signal::all();
    $teachers = Teacher::all();
    return view('signal', compact('signals', 'teachers'));
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::post('/checkout', [StripeController::class, 'checkout'])->name('checkout');
Route::get('/success', [StripeController::class, 'success'])->name('success');
Route::get('/cancel', [StripeController::class, 'cancel'])->name('cancel');



require __DIR__.'/auth.php';
