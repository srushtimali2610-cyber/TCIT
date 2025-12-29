<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/courses', function () {
    return view('courses');
})->name('courses');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

use Illuminate\Http\Request;
use App\Models\Contact;

Route::post('/contact', function (Request $request) {

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'message' => 'required|string',
    ]);

    Contact::create($request->all());

    return redirect()
        ->route('contact')
        ->with('success', 'Message sent successfully!');

})->name('contact.post');


use App\Http\Controllers\Auth\RegisterController;

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.post');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

use Illuminate\Support\Facades\Hash;
use App\Models\User;

Route::post('/login', function (Request $request) {

    // Validate input
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    // Find user by email
    $user = User::where('email', $request->email)->first();

    if ($user && Hash::check($request->password, $user->password)) {
        // Correct credentials
        session([
            'is_logged_in' => true,
            'user_name' => $user->name,
            'user_id' => $user->id
        ]);

        return redirect()->route('home')
            ->with('success', 'Logged in successfully');
    } else {
        // Invalid credentials
        return redirect()->back()
            ->with('error', 'Invalid email or password');
    }

})->name('login.post');


Route::post('/logout', function () {
    session()->forget(['is_logged_in', 'user_name']);

    return redirect()->route('home')
        ->with('success', 'Logged out successfully');
})->name('logout');