<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
$services = [
    ['nom' => 'Site Vitrine', 'description' => 'Site responsive multi-pages.', 'tarif' => 120000],
    ['nom' => 'Application Web', 'description' => 'Développement sur mesure avec Laravel.', 'tarif' => 350000],
];

return view('pages.accueil', compact('services'));
})->name('accueil');

Route::get('/services', function () {
$estPromo = true;

return view('pages.services', compact('estPromo'));
})->name('services');

Route::get('/contact', function () {
return view('pages.contact');
})->name('contact');

Route::get('/login', function () {
return view('pages.login');
})->name('login');