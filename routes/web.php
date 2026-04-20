<?php

use Illuminate\Support\Facades\Route;
use App\Models\Promotion;
use App\Models\News;

Route::get('/', function () {
    $promotions = Promotion::active()->latest()->take(3)->get();
    $aktualnosci = News::active()->latest()->take(3)->get();
    return view('welcome', compact('promotions', 'aktualnosci'));
});

Route::get('/o-nas', function () {
    return view('pages.about');
})->name('about');

Route::get('/wycena', function () {
    return view('pages.price');
})->name('price');

Route::get('/kontakt', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/hosting', function () {
    return view('pages.hosting');
})->name('hosting');

Route::view('/sklepy', 'pages.sklepy')->name('sklepy');

Route::get('/promocje', function () {
    $promotions = Promotion::active()->paginate(12);
    return view('pages.promocje', compact('promotions'));
})->name('promocje');

Route::get('/promocje/{slug}', function ($slug) {
    $promotion = Promotion::active()->where('slug', $slug)->firstOrFail();
    return view('pages.promocja-szczegoly', compact('promotion'));
})->name('promocja.szczegoly');

Route::get('/aktualnosci', function () {
    $aktualnosci = News::active()->latest()->paginate(9);
    return view('pages.aktualnosci', compact('aktualnosci'));
})->name('aktualnosci');

Route::get('/aktualnosci/{slug}', function ($slug) {
    $aktualnosc = News::active()->where('slug', $slug)->firstOrFail();
    return view('pages.aktualnosci-szczegoly', compact('aktualnosc'));
})->name('aktualnosc.szczegoly');

Route::view('/plan-centrum', 'pages.plan')->name('plan');