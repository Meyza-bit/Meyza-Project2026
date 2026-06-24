<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DocumentationFileController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/Kontak', [KontakController::class, 'index'])->name('Kontak');
Route::get('/Profil', [ProfilController::class, 'index'])->name('Profil');
Route::resource('campaign', CampaignController::class);
Route::resource('donation', DonationController::class);

Route::get('/documentation_files', [DocumentationFileController::class, 'index'])->name('documentation_files.index');
Route::post('/documentation_files', [DocumentationFileController::class, 'store'])->name('documentation_files.store');
Route::delete('/documentation_files/{documentationFile}', [DocumentationFileController::class, 'destroy'])->name('documentation_files.destroy');
