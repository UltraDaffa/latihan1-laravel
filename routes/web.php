<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Halo, nama saya Daffa Akbar Widyanto";
});

// 2. Routing dengan parameter
Route::get('/user/{nama}', function ($nama) {
    return "Halo, nama kamu adalah Hitler ";
});

// 3. Routing dengan parameter opsional
Route::get('/user2/{nama?}', function ($nama = "Tamu") {
    return "Selamat datang, " . $nama;
});

// 4. Routing dengan view (profile.blade.php)
Route::get('/profile', function () {
    return view('profile');
});

// 5. Routing dengan data ke view (about.blade.php)
Route::get('/about', function () {
    return view('about', ['name' => 'Nama aku Daffa Akbar Widyanto']);
});

// 6. Routing dengan named route
Route::get('/home', function () {
    return "Ini halaman Home!";
})->name('home.page');


