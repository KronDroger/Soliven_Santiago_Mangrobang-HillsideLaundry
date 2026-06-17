<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\StaffManagementController;
use App\Http\Controllers\Admin\LoginLogsController;

// API Controllers
use App\Http\Controllers\Api\ServiceController as ApiServiceController;
use App\Http\Controllers\Api\ProductController as ApiProductController;
use App\Http\Controllers\Api\ApiCustomerController;
use App\Http\Controllers\Api\ApiAddonController;    

Route::get('/', fn() => redirect('/dashboard'));

// Auth routes with OTP
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post'); 
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post'); 
    
    // OTP Verification Routes
    Route::post('/verify-otp', [AuthController::class, 'verifyOTP'])->name('verify-otp');
    Route::post('/resend-otp', [AuthController::class, 'resendOTP'])->name('resend-otp');
    Route::post('/verify-login-otp', [AuthController::class, 'verifyLoginOTP'])->name('verify-login-otp');
    Route::post('/resend-login-otp', [AuthController::class, 'resendLoginOTP'])->name('resend-login-otp');
    
    // Password Reset Routes
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
    Route::get('/password/reset/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
});


// Logout route
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Protected routes
Route::middleware(['auth', 'account.active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // POS Routes with receipt
    Route::prefix('pos')->group(function () {
        Route::get('/', [PosController::class, 'index'])->name('pos.index');
        Route::post('/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
        // Add these receipt routes inside the protected group:
        Route::get('/receipt/{order}', [PosController::class, 'receipt'])->name('pos.receipt');
        Route::get('/receipt/{order}/download', [PosController::class, 'downloadReceipt'])->name('pos.receipt.download');
        Route::get('/receipt/{order}/print', [PosController::class, 'printReceipt'])->name('pos.receipt.print');
    });

    Route::prefix('customers')->group(function () {
        Route::get('/', [CustomerController::class, 'page'])->name('customers.page');
    });

    Route::get('/inventory', [InventoryController::class, 'page'])->name('inventory.page');
    Route::get('/inventory/archived', [InventoryController::class, 'archived'])->name('inventory.archived');
    Route::get('/inventory/usage-report', [InventoryController::class, 'usageReport'])->name('inventory.usage-report');

    Route::prefix('sales')->group(function () {
        Route::get('/', [SalesReportController::class, 'page'])->name('sales.page');
        Route::get('/report', [SalesReportController::class, 'index'])->name('sales.report');
    });

    Route::prefix('admin')->middleware('role:admin,superadmin')->group(function () {
        Route::get('/staff', [StaffManagementController::class, 'index'])->name('admin.staff.index');
        Route::post('/staff/{user}/approve', [StaffManagementController::class, 'approve'])->name('admin.staff.approve');
        Route::post('/staff/{user}/activate', [StaffManagementController::class, 'activate'])->name('admin.staff.activate');
        Route::post('/staff/{user}/deactivate', [StaffManagementController::class, 'deactivate'])->name('admin.staff.deactivate');
        Route::post('/staff/{user}/unlock', [StaffManagementController::class, 'unlock'])->name('admin.staff.unlock');
        Route::post('/staff/{user}/change-role', [StaffManagementController::class, 'changeRole'])->name('admin.staff.change-role');
        Route::get('/audit-logs', [StaffManagementController::class, 'auditLogs'])->name('admin.audit-logs.index');
        Route::get('/login-logs', [LoginLogsController::class, 'index'])->name('admin.login-logs.index');
    });
});

// API Routes
Route::prefix('api')->group(function () {
    // Customers API
    Route::prefix('customers')->group(function () {
        Route::get('/', [ApiCustomerController::class, 'index']);
        Route::get('/archived', [ApiCustomerController::class, 'archived']);
        Route::post('/', [ApiCustomerController::class, 'store']);
        Route::get('/{id}', [ApiCustomerController::class, 'show']);
        Route::put('/{id}', [ApiCustomerController::class, 'update']);
        Route::delete('/{id}', [ApiCustomerController::class, 'destroy']);
        Route::patch('/{id}/restore', [ApiCustomerController::class, 'restore']);
    });

    // Services API
    Route::prefix('services')->group(function () {
        Route::get('/', [ApiServiceController::class, 'index']);
        Route::get('/{service}', [ApiServiceController::class, 'show']);
        Route::post('/', [ApiServiceController::class, 'store']);
        Route::put('/{service}', [ApiServiceController::class, 'update']);
        Route::delete('/{service}', [ApiServiceController::class, 'destroy']);
        Route::patch('/{service}/archive', [ApiServiceController::class, 'archive']);
        Route::patch('/{id}/restore', [ApiServiceController::class, 'restore']);
    });

    // Products API
    Route::prefix('products')->group(function () {
        Route::get('/', [ApiProductController::class, 'index']);
        Route::get('/{product}', [ApiProductController::class, 'show']);
        Route::post('/', [ApiProductController::class, 'store']);
        Route::put('/{product}', [ApiProductController::class, 'update']);
        Route::delete('/{product}', [ApiProductController::class, 'destroy']);
        Route::patch('/{product}/archive', [ApiProductController::class, 'archive']);
        Route::patch('/{id}/restore', [ApiProductController::class, 'restore']);
        Route::post('/use', [App\Http\Controllers\ProductController::class, 'useProduct']);
    });

    // Addons API
    Route::get('/addons', [ApiAddonController::class, 'index']);    

    // Order status API
    Route::prefix('orders')->group(function () {
        Route::patch('/{order}/status', [PosController::class, 'updateStatus']);
        Route::patch('/{order}/claim', [PosController::class, 'claimOrder']);
    });

    // Sales API Routes - ADDED
    Route::prefix('sales')->group(function () {
        Route::get('/transactions', [PosController::class, 'getSalesTransactions']);
        Route::get('/report', [SalesReportController::class, 'index']);
    });

     Route::get('/check-users', function() {
    $users = \App\Models\User::all();
    
    if ($users->count() === 0) {
        return "No users in database!";
    }
    
    $result = "Users in database:<br><br>";
    foreach ($users as $user) {
        $result .= "ID: {$user->id}<br>";
        $result .= "Name: {$user->name}<br>";
        $result .= "Email: {$user->email}<br>";
        $result .= "Verified: " . ($user->is_verified ? '✅ Yes' : '❌ No') . "<br>";
        $result .= "Role: {$user->role}<br>";
        $result .= "Created: {$user->created_at}<br>";
        $result .= "---<br><br>";
    }
    
    return $result;
});
}); 