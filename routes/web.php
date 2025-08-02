<?php

use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('analyze-pdf', [PdfController::class, 'analyzePdf'])->name('analyze.pdf');
