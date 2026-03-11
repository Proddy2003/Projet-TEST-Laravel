<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\BurgerController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\PaymentController;

// Page principale
Route::get('/', [CommandeController::class, 'catalogue'])->name('home');

// Statistiques admin
Route::get('/admin/statistiques', [StatistiqueController::class, 'index'])
    ->name('admin.statistiques');

// Chatbot
Route::post('/chatbot', [ChatbotController::class, 'message']);

// Routes Burgers
Route::get('/burgers', [BurgerController::class, 'index'])->name('burgers.index');
Route::get('/burgers/create', [BurgerController::class, 'create'])->name('burgers.create');
Route::post('/burgers', [BurgerController::class, 'store'])->name('burgers.store');
Route::get('/burgers/{id}/edit', [BurgerController::class, 'edit'])->whereNumber('id')->name('burgers.edit');
Route::put('/burgers/{id}', [BurgerController::class, 'update'])->whereNumber('id')->name('burgers.update');
Route::delete('/burgers/{id}', [BurgerController::class, 'destroy'])->whereNumber('id')->name('burgers.destroy');

// Côté client
Route::get('/catalogue', [CommandeController::class, 'catalogue'])->name('catalogue');
Route::get('/burgers/{id}', [CommandeController::class, 'showBurger'])->whereNumber('id')->name('burger.show');
Route::get('/commande/create', [CommandeController::class, 'create'])->name('commande.create');
Route::post('/commande', [CommandeController::class, 'store'])->name('commande.store');

// Côté gestionnaire
Route::get('/admin/commandes', [CommandeController::class, 'index'])->name('admin.commandes.index');

// PDF des commandes (toujours avant {id})
Route::get('/admin/commandes/pdf', [CommandeController::class, 'exportPdf'])->name('admin.commandes.pdf');

// Voir une commande
Route::get('/admin/commandes/{id}', [CommandeController::class, 'show'])
    ->whereNumber('id')
    ->name('admin.commandes.show');

Route::put('/admin/commandes/{id}/statut', [CommandeController::class, 'updateStatut'])
    ->whereNumber('id')
    ->name('admin.commandes.updateStatut');

Route::delete('/admin/commandes/{id}', [CommandeController::class, 'destroy'])
    ->whereNumber('id')
    ->name('admin.commandes.destroy');

// Paiements
Route::get('/paiement/stripe/{id}', [PaymentController::class,'stripe'])->name('paiement.stripe');
Route::get('/paiement/paypal/{id}', [PaymentController::class,'paypal'])->name('paiement.paypal');
Route::get('/paiement/orange/{id}', [PaymentController::class,'orange'])->name('paiement.orange');
Route::get('/paiement/success/{id}', [PaymentController::class,'success'])->name('paiement.success');
Route::get('/paiement/cancel', [PaymentController::class,'cancel'])->name('paiement.cancel');
