<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\DealRequestController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserOtpController;
use App\Http\Controllers\VerifyEmailController;
use App\Http\Controllers\ResendEmailVerificationController;
use Illuminate\Support\Facades\Route;

// ── Public ────────────────────────────────────────────────────
Route::post('/register',        [AuthController::class, 'register']);
Route::post('/login',           [AuthController::class, 'login']);
Route::post('/verify-otp',      [AuthController::class, 'verifyOtp']);
Route::post('/resend-otp',      [AuthController::class, 'resendOtp']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);

Route::post('/verify-email', [UserOtpController::class, 'verifyOtp']);

Route::get('/email/verify/{id}/{hash}', [VerifyEmailController::class, 'verify'])
    ->name('verification.verify')
    ->middleware(['signed', 'throttle:6,1']);

Route::post('/email/resend', [ResendEmailVerificationController::class, 'resend'])
    ->middleware('throttle:6,1');

Route::get('/getRoles', [RoleController::class, 'readAllRoles']);

// Public product browsing
Route::get('/products',      [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Public deal request browsing
Route::get('/getDealRequests',     [DealRequestController::class, 'readAllDealRequests']);
Route::get('/getDealRequest/{id}', [DealRequestController::class, 'readDealRequest']);

// ── Protected ─────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // ── Auth ───────────────────────────────────────────────────
    Route::get('/userInfo',  [AuthController::class, 'userInfo']);
    Route::post('/logout',   [AuthController::class, 'logout']);
    Route::get('/profile',   [AuthController::class, 'profile']);
    Route::put('/profile',   [AuthController::class, 'updateProfile']);

    // ── Roles ──────────────────────────────────────────────────
    Route::post('/saveRole',          [RoleController::class, 'createRole']);
    Route::get('/getRole/{id}',       [RoleController::class, 'readRole']);
    Route::post('/updateRole/{id}',   [RoleController::class, 'updateRole']);
    Route::delete('/deleteRole/{id}', [RoleController::class, 'deleteRole']);

    // ── Categories ─────────────────────────────────────────────
    Route::post('/saveCategory',          [CategoryController::class, 'createCategory']);
    Route::get('/getCategories',          [CategoryController::class, 'readAllCategories']);
    Route::get('/getCategory/{id}',       [CategoryController::class, 'readCategory']);
    Route::post('/updateCategory/{id}',   [CategoryController::class, 'updateCategory']);
    Route::delete('/deleteCategory/{id}', [CategoryController::class, 'deleteCategory']);

    // ── Deal Requests ──────────────────────────────────────────
    Route::get('/myDealRequests',            [DealRequestController::class, 'getMyDealRequests']);
    Route::post('/saveDealRequest',          [DealRequestController::class, 'createDealRequest']);
    Route::post('/updateDealRequest/{id}',   [DealRequestController::class, 'updateDealRequest']);
    Route::delete('/deleteDealRequest/{id}', [DealRequestController::class, 'deleteDealRequest']);

    // ── Offers ─────────────────────────────────────────────────
    Route::get('/getOffers',                       [OfferController::class, 'index']);
    Route::get('/getOffer/{id}',                   [OfferController::class, 'show']);
    Route::get('/getOffersForRequest/{requestId}', [OfferController::class, 'readOffersForRequest']);
    Route::get('/myOffers',                        [OfferController::class, 'myOffers']);
    Route::post('/saveOffer',                      [OfferController::class, 'store']);
    Route::post('/updateOffer/{id}',               [OfferController::class, 'update']);
    Route::delete('/deleteOffer/{id}',             [OfferController::class, 'destroy']);
    Route::post('/acceptOffer/{id}',               [OfferController::class, 'accept']);

    // ── Deals ──────────────────────────────────────────────────
    Route::get('/getDeals',           [DealController::class, 'readAllDeals']);
    Route::get('/getDeal/{id}',       [DealController::class, 'readDeal']);
    Route::get('/myDeals',            [DealController::class, 'getMyDeals']);
    Route::get('/myEarnings',         [DealController::class, 'getMyEarnings']);
    Route::post('/saveDeal',          [DealController::class, 'createDeal']);
    Route::post('/updateDeal/{id}',   [DealController::class, 'updateDeal']);
    Route::delete('/deleteDeal/{id}', [DealController::class, 'deleteDeal']);

    // ── Products ───────────────────────────────────────────────
    Route::get('/myProducts',              [ProductController::class, 'myProducts']);
    Route::get('/seller/products',         [ProductController::class, 'myProducts']);
    Route::post('/products',               [ProductController::class, 'store']);
    Route::post('/products/{id}',          [ProductController::class, 'update']); // ✅ supports _method=PUT from FormData
    Route::put('/products/{id}',           [ProductController::class, 'update']);
    Route::delete('/products/{id}',        [ProductController::class, 'destroy']);
    Route::delete('/seller/products/{id}', [ProductController::class, 'destroy']); // ✅ alias

    // ── Orders ─────────────────────────────────────────────────
    Route::get('/orders',               [OrderController::class, 'buyerOrders']);
    Route::get('/orders/{id}',          [OrderController::class, 'show']);
    Route::get('/seller/orders',        [OrderController::class, 'sellerOrders']);
    Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus']);

    // ── Messages ───────────────────────────────────────────────
    Route::get('/messages/unread/count',    [MessageController::class, 'unreadCount']);
    Route::get('/messages/{dealRequestId}', [MessageController::class, 'index']);
    Route::post('/messages',                [MessageController::class, 'store']);

    // ── Payments ───────────────────────────────────────────────
   Route::post('/payments',                [PaymentController::class, 'store']);
Route::post('/payments/{id}/confirm',   [PaymentController::class, 'confirm']);
Route::get('/payments/deal/{dealRequestId}', [PaymentController::class, 'show']);
Route::patch('/seller/orders/{id}', [OrderController::class, 'updateStatus']);
Route::post('/orders/{id}/confirm-payment', [OrderController::class, 'confirmPayment']);
});