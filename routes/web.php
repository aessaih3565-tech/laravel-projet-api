<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;


Route::get('/produits', [ProduitController::class, 'index']);
