<?php

use Illuminate\Support\Facades\Route;
use App\Models\Portfolio;

Route::get('/', function () {
    $portfolios = Portfolio::all()->groupBy('category');
    return view('home', compact('portfolios'));
});
