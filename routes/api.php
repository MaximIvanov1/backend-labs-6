<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SubscriberController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/**
 * @OA\Info(
 *     title="Subscriber API",
 *     version="1.0.0",
 *     description="API for managing subscribers with Keycloak authentication",
 *     contact=@OA\Contact(
 *         name="Support",
 *         email="support@example.com"
 *     )
 * )
 *
 * @OA\SecurityScheme(
 *     type="http",
 *     description="Login with username and password to get the authentication token",
 *     name="Token based based auth",
 *     in="header",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     securityScheme="bearerAuth",
 * )
 *
 * @OA\Server(
 *     url="http://localhost:8000",
 *     description="Local development server"
 * )
 * 
 * @OA\Server(
 *     url="http://127.0.0.1:8000",
 *     description="Local server"
 * )
 */

// ============================================================================
// PUBLIC ROUTES (без авторизації)
// ============================================================================

/**
 * @OA\Get(
 *     path="/api/public/health",
 *     tags={"Public"},
 *     summary="Health check",
 *     description="Check API health status",
 *     @OA\Response(
 *         response=200,
 *         description="API is healthy",
 *         @OA\JsonContent(
 *             @OA\Property(property="status", type="string", example="ok"),
 *             @OA\Property(property="timestamp", type="string", format="date-time")
 *         )
 *     )
 * )
 */
Route::get('/public/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
        'message' => 'API is running'
    ]);
});

// ============================================================================
// PROTECTED ROUTES (потребують авторизацію)
// ============================================================================

Route::middleware('auth:api')->group(function () {
    
    /**
     * GET /api/user - Отримати інформацію про поточного користувача
     * Кожен авторизований користувач може побачити свою інформацію
     */
    Route::get('/user', function (Request $request) {
        $user = $request->user();
        
        return response()->json([
            'status' => 'success',
            'message' => 'User info retrieved successfully',
            'data' => [
                'id' => $user->sub ?? null,
                'username' => $user->preferred_username ?? null,
                'email' => $user->email ?? null,
                'name' => $user->name ?? null,
                'roles' => $user->getRealmRoles() ?? [],
                'realm_access' => $user->realm_access ?? []
            ]
        ]);
    });

    // ========================================================================
    // SUBSCRIBER ROUTES
    // ========================================================================

    /**
     * GET /api/subscribers - Отримати список всіх підписників
     * Вимога: SubscriberApiViewer або SubscriberApiWriter роль
     */
    Route::get('/subscribers', [SubscriberController::class, 'index'])
        ->name('subscribers.index');

    /**
     * GET /api/subscribers/{id} - Отримати інформацію про окремого підписника
     * Вимога: SubscriberApiViewer або SubscriberApiWriter роль
     */
    Route::get('/subscribers/{id}', [SubscriberController::class, 'show'])
        ->name('subscribers.show');

    /**
     * POST /api/subscribers - Створити нового підписника
     * Вимога: SubscriberApiWriter роль
     */
    Route::post('/subscribers', [SubscriberController::class, 'store'])
        ->name('subscribers.store');

    /**
     * PUT /api/subscribers/{id} - Оновити інформацію про підписника
     * Вимога: SubscriberApiWriter роль
     */
    Route::put('/subscribers/{id}', [SubscriberController::class, 'update'])
        ->name('subscribers.update');

    /**
     * DELETE /api/subscribers/{id} - Видалити підписника
     * Вимога: SubscriberApiWriter роль
     */
    Route::delete('/subscribers/{id}', [SubscriberController::class, 'destroy'])
        ->name('subscribers.destroy');
});

// ============================================================================
// DOCUMENTATION & FALLBACK
// ============================================================================

/**
 * Інші маршрути повертають 404
 */
Route::fallback(function () {
    return response()->json([
        'status' => 'error',
        'message' => 'Endpoint not found',
        'documentation' => '/api/documentation'
    ], 404);
});