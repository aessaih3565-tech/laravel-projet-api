<?php
use Illuminate\Http\Request;
use App\Http\Controllers\Api\ProduitController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/bonjour', function () {
    return response()->json([
        'message' => 'Bonjour depuis notre API Laravel'
    ]);
});
Route::post('/produits', [ProduitController::class, 'store']);
require __DIR__ . '/api/produits.php';
