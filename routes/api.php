<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\Api\WilayaController;
use App\Http\Controllers\Api\SecteurActiviteController;
use App\Http\Controllers\Api\SegmentActiviteController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\ProjetController;
use App\Http\Controllers\Api\ProduitController;
use App\Http\Controllers\Api\PlageHoraireController;
use App\Http\Controllers\Api\ModePaiementController;
use App\Http\Controllers\Api\ProgrammeController;
use App\Http\Controllers\Api\CommandeController;
use App\Http\Controllers\Api\ReclamationController;
use App\Http\Controllers\Api\ReclamationDetailController;
use App\Http\Controllers\Api\AuthController;

// ===== Auth =====
Route::post('login', [AuthController::class, 'login']);

// ===== Protected Routes =====
Route::middleware('auth:sanctum')->group(function () {

    Route::get('me', function (Request $request) {
        return $request->user();
    });

    Route::post('logout', function (Request $request) {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'تم تسجيل الخروج']);
    });

    Route::get('clients/me', [ClientController::class, 'showMe']);
    Route::get('projets/me', [ProjetController::class, 'showMe']);

    // ===== Admin Only =====
    Route::middleware('admin')->group(function() {

        Route::apiResource('wilayas', WilayaController::class);
        Route::get('wilayas/{wilaya}/fct', [WilayaController::class, 'fct']);

        Route::apiResource('secteurs', SecteurActiviteController::class);
        Route::get('secteurs/{secteur}/fct', [SecteurActiviteController::class, 'fct']);

        Route::apiResource('segments', SegmentActiviteController::class);
        Route::get('segments/{segment}/fct', [SegmentActiviteController::class, 'fct']);

        Route::apiResource('clients', ClientController::class);
        Route::apiResource('projets', ProjetController::class);
        Route::apiResource('produits', ProduitController::class);
        Route::apiResource('plages', PlageHoraireController::class);
        Route::apiResource('paiements', ModePaiementController::class);
        Route::apiResource('programmes', ProgrammeController::class);
        Route::apiResource('commandes', CommandeController::class);
        Route::apiResource('reclamations', ReclamationController::class);

        // ✅ إصلاح: تحديد اسم الـ parameter صراحةً
        Route::apiResource('reclamadetails', ReclamationDetailController::class)
             ->parameters(['reclamadetails' => 'detail']);
    });
});