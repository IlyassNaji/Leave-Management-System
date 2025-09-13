<?php

use App\Http\Controllers\DemandeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home'); 

Route::get('/dashboard', [HomeController::class, 'redirect'])->name('dashboard');
Route::post('/import', [HomeController::class, 'import'])->name('import');
Route::get('/import', [HomeController::class, 'importer'])->name('importer');
Route::prefix('/demande')->group(function () {
    Route::get('/', [DemandeController::class, 'index'])->name('demande.index');
    Route::get('/create', [DemandeController::class, 'create'])->name('demande.create');
    Route::get('/search', [DemandeController::class, 'search'])->name('demande.search');
    Route::get('/{demande}', [DemandeController::class, 'show'])->name('demande.details');
    Route::post('/', [DemandeController::class, 'store'])->name('demande.store');
    Route::get('/{demande}/edit', [DemandeController::class, 'edit'])->name('demande.edit');
    Route::put('/{demande}', [DemandeController::class, 'update'])->name('demande.update');
    Route::get('/{demande}/destroy', [DemandeController::class, 'destroy'])->name('demande.delete');
    Route::get('/{demande}/accepted', [DemandeController::class, 'accept'])->name('demande.accept');
    Route::get('/{demande}/refused', [DemandeController::class, 'reject'])->name('demande.reject');

});

Route::prefix('/utilisateur')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('user.index'); // Using 'user' for consistency
    Route::get('/create', [UserController::class, 'create'])->name('user.create');
    Route::get('/search', [UserController::class, 'search'])->name('user.search');
    Route::get('/{user}', [UserController::class, 'show'])->name('user.details'); // Using 'user' for consistency
    Route::post('/', [UserController::class, 'store'])->name('user.store');
    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('user.edit'); // Using 'user' for consistency
    Route::put('/{user}', [UserController::class, 'update'])->name('user.update'); // Using 'user' for consistency
    Route::get('/{user}/destroy', [UserController::class, 'destroy'])->name('user.delete'); // Using 'user' for consistency
});



