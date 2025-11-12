<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/main', function () {
    return view('layouts.main');
});

Route::get('/login', function () {
    return view('login'); 
})->name('login');


Route::post('/login', function (Request $request) {
    $data = [
        'email' => $request->input('email'),
        'password' => $request->input('password'),
    ];


    session(['submittedData' => $data]);

 
    return redirect()->route('dashboard');
})->name('login.post');


Route::get('/table', function () {
    $data = session('submittedData');


    if (!$data) {
        return redirect()->route('login')->with('error', 'Belum ada data yang dikirim.');
    }

  
    return view('table', ['data' => $data]);
})->name('dashboard');



