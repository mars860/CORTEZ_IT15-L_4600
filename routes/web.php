<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('login');
});

Route::post('/login', function () {
    $username = request('username');
    return redirect('/dashboard')->with('username', $username);
});

Route::get('/dashboard', function () {
    $stats = DB::table('stats')->first();
    return view('dashboard', [
        'username' => session('username'),
        'stats' => $stats,
    ]);
});