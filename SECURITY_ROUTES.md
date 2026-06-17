# Security Implementation - Routes Configuration

This guide shows how to configure routes for the new security policies.

## File: routes/web.php

Add the following routes to enable all security features:

```php
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ChangePasswordController;
use Illuminate\Support\Facades\Route;

// ============================================================
// AUTHENTICATION ROUTES (No middleware required)
// ============================================================

Route::controller(AuthController::class)->group(function () {
    // Registration routes
    Route::post('/register', 'register')->name('register');
    Route::post('/verify-otp', 'verifyOTP')->name('verify.otp');
    Route::post('/resend-otp', 'resendOTP')->name('resend.otp');
    
    // Login routes
    Route::post('/login', 'login')->name('login');
    Route::post('/verify-login-otp', 'verifyLoginOTP')->name('verify.login.otp');
    Route::post('/resend-login-otp', 'resendLoginOTP')->name('resend.login.otp');
    
    // Logout
    Route::post('/logout', 'logout')->name('logout');
    
    // Get current user
    Route::get('/user', 'user')->name('user');
});

// ============================================================
// PASSWORD MANAGEMENT ROUTES (No middleware required)
// ============================================================

Route::controller(ForgotPasswordController::class)->group(function () {
    Route::get('/forgot-password', 'showForgotPasswordForm')->name('password.forgot');
    Route::post('/forgot-password', 'sendResetLink')->name('password.email');
    
    Route::get('/reset-password/{token}', 'showResetForm')->name('password.reset');
    Route::post('/reset-password', 'resetPassword')->name('password.update');
});

// ============================================================
// PROTECTED ROUTES (Requires Authentication)
// ============================================================

Route::middleware('auth')->group(function () {
    // Password change routes
    Route::controller(ChangePasswordController::class)->group(function () {
        Route::get('/change-password', 'show')->name('change-password');
        Route::post('/change-password', 'update')->name('password.change');
        Route::get('/password-policy', 'getPolicyInfo')->name('password.policy');
    });
    
    // Dashboard and other authenticated routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Apply password change enforcement middleware to protected routes
    Route::middleware('password.change.enforce')->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        // ... other protected routes
    });
});

// ============================================================
// ADMIN ROUTES (Requires Authentication + Admin Role)
// ============================================================

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::post('/admin/users/{user}/unlock', [AdminUserController::class, 'unlock'])->name('admin.users.unlock');
    Route::post('/admin/users/{user}/force-password-change', [AdminUserController::class, 'forcePasswordChange'])
        ->name('admin.users.force-password-change');
    Route::get('/admin/security/login-attempts', [SecurityController::class, 'loginAttempts'])
        ->name('admin.security.login-attempts');
    Route::get('/admin/security/password-history', [SecurityController::class, 'passwordHistory'])
        ->name('admin.security.password-history');
});
```

## File: routes/api.php

Add the following routes for API authentication:

```php
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ChangePasswordController;
use Illuminate\Support\Facades\Route;

// ============================================================
// API AUTHENTICATION ROUTES (No middleware required)
// ============================================================

Route::controller(AuthController::class)->group(function () {
    // Registration
    Route::post('/auth/register', 'register');
    Route::post('/auth/verify-otp', 'verifyOTP');
    Route::post('/auth/resend-otp', 'resendOTP');
    
    // Login
    Route::post('/auth/login', 'login');
    Route::post('/auth/verify-login-otp', 'verifyLoginOTP');
    Route::post('/auth/resend-login-otp', 'resendLoginOTP');
    
    // Password Management
    Route::post('/auth/logout', 'logout');
    Route::get('/auth/user', 'user');
});

Route::controller(ForgotPasswordController::class)->group(function () {
    Route::post('/auth/forgot-password', 'sendResetLink');
    Route::post('/auth/reset-password', 'resetPassword');
});

// ============================================================
// PROTECTED API ROUTES (Requires Authentication)
// ============================================================

Route::middleware('auth:sanctum')->group(function () {
    // Password Management
    Route::controller(ChangePasswordController::class)->group(function () {
        Route::post('/auth/change-password', 'update');
        Route::get('/auth/password-policy', 'getPolicyInfo');
    });
    
    // API endpoints requiring authentication
    Route::get('/orders', [OrderApiController::class, 'index']);
    Route::get('/customers', [CustomerApiController::class, 'index']);
    Route::get('/services', [ServiceApiController::class, 'index']);
    // ... other protected API routes
});
```

## File: app/Http/Kernel.php

Register the middleware:

```php
<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middlewareGroups = [
        'web' => [
            // ... existing middleware
        ],

        'api' => [
            // ... existing middleware
        ],
    ];

    protected $routeMiddleware = [
        // ... existing middleware
        
        // Add security middleware
        'password.change.enforce' => \App\Http\Middleware\EnforcePasswordChange::class,
        'admin' => \App\Http\Middleware\IsAdmin::class,
    ];
}
```

## File: app/Http/Middleware/IsAdmin.php

Create admin role middleware:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        abort(403, 'Unauthorized');
    }
}
```

## View/Blade Template Integration

### Include password policy warning in layouts

**File: resources/views/layouts/app.blade.php**

```blade
@if(auth()->check())
    @php
        $passwordStatus = \App\Services\SecurityService::getPasswordExpiryStatus(auth()->user());
    @endphp
    
    @if($passwordStatus['message'])
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Password Alert:</strong> {{ $passwordStatus['message'] }}
            <a href="{{ route('change-password') }}" class="alert-link">Change Password</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
@endif

<!-- Rest of layout -->
```

### Display login history for users

**File: resources/views/user/security.blade.php**

```blade
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Security Settings</h2>
    
    <!-- Password Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h4>Password Management</h4>
        </div>
        <div class="card-body">
            <p>Password expires in: <strong>{{ auth()->user()->getDaysUntilPasswordExpiry() }} days</strong></p>
            <a href="{{ route('change-password') }}" class="btn btn-primary">Change Password</a>
        </div>
    </div>
    
    <!-- Login Attempts Section -->
    <div class="card">
        <div class="card-header">
            <h4>Recent Login Attempts</h4>
        </div>
        <div class="card-body">
            @php
                $attempts = \App\Services\SecurityService::getUserLoginHistory(auth()->user(), 10);
            @endphp
            
            @if($attempts->isEmpty())
                <p>No login attempts found.</p>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>IP Address</th>
                            <th>Device</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attempts as $attempt)
                            <tr>
                                <td>{{ $attempt->created_at->format('M d, Y H:i:s') }}</td>
                                <td>
                                    <span class="badge {{ $attempt->successful ? 'bg-success' : 'bg-danger' }}">
                                        {{ $attempt->successful ? 'Success' : 'Failed' }}
                                    </span>
                                </td>
                                <td><code>{{ $attempt->ip_address }}</code></td>
                                <td>{{ Str::limit($attempt->user_agent, 30) }}</td>
                                <td>{{ $attempt->reason }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
```

## Admin Dashboard Integration

### Display user security status

**File: resources/views/admin/users/index.blade.php**

```blade
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>User Management</h2>
    
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Account Locked</th>
                <th>Password Expires</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->is_verified ? '✓ Verified' : '✗ Unverified' }}</td>
                    <td>
                        @if($user->isLocked())
                            <span class="badge bg-danger">Locked</span>
                        @else
                            <span class="badge bg-success">Active</span>
                        @endif
                    </td>
                    <td>
                        {{ $user->getDaysUntilPasswordExpiry() }} days
                    </td>
                    <td>
                        @if($user->isLocked())
                            <form action="{{ route('admin.users.unlock', $user) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-warning">Unlock</button>
                            </form>
                        @endif
                        
                        <form action="{{ route('admin.users.force-password-change', $user) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-info">Force Password Change</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
```

## Configuration

### Environment Variables

Add to `.env`:

```env
# Security Policy Settings
SECURITY_MAX_LOGIN_ATTEMPTS=5
SECURITY_LOCKOUT_DURATION_MINUTES=30
SECURITY_PASSWORD_EXPIRY_DAYS=90
SECURITY_PASSWORD_HISTORY_COUNT=5
```

### Config File: config/security.php

Create a new config file:

```php
<?php

return [
    'max_login_attempts' => env('SECURITY_MAX_LOGIN_ATTEMPTS', 5),
    'lockout_duration_minutes' => env('SECURITY_LOCKOUT_DURATION_MINUTES', 30),
    'password_expiry_days' => env('SECURITY_PASSWORD_EXPIRY_DAYS', 90),
    'password_history_count' => env('SECURITY_PASSWORD_HISTORY_COUNT', 5),
    'password_min_length' => 8,
    'password_failed_attempt_window' => 15, // minutes
];
```

## Running Migrations

After creating the migration files, run:

```bash
php artisan migrate

# Or for specific migration:
php artisan migrate --path=database/migrations/2025_01_09_000000_add_security_policies_to_users_table.php
```

## Testing Security Features

### Create test user with strong password

```php
// In tests
$user = User::factory()->create([
    'password' => Hash::make('TestP@ss123'),
    'is_verified' => true
]);
```

### Test failed login attempt tracking

```php
// In tests
$this->post('/login', [
    'email' => $user->email,
    'password' => 'wrongpassword'
]);

$this->assertEquals(1, $user->failed_login_attempts);
```

### Test account locking

```php
// In tests
for ($i = 0; $i < 5; $i++) {
    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrongpassword'
    ]);
}

$user->refresh();
$this->assertTrue($user->isLocked());
```

## Maintenance Commands

### Cleanup old login attempts

Create in `app/Console/Commands/CleanupLoginAttempts.php`:

```php
<?php

namespace App\Console\Commands;

use App\Services\SecurityService;
use Illuminate\Console\Command;

class CleanupLoginAttempts extends Command
{
    protected $signature = 'security:cleanup-attempts {--days=90}';
    protected $description = 'Cleanup old login attempts';

    public function handle()
    {
        $days = $this->option('days');
        $deleted = SecurityService::cleanupOldLoginAttempts($days);
        
        $this->info("Deleted $deleted old login attempts");
    }
}
```

Add to `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('security:cleanup-attempts')
        ->daily()
        ->at('02:00');
}
```

## Deployment Checklist

- [ ] Run migrations for new tables
- [ ] Configure strong password validation rules
- [ ] Set password expiry days in config
- [ ] Configure email notifications
- [ ] Update web routes with security middleware
- [ ] Remove debug_otp from API responses
- [ ] Enable HTTPS on production
- [ ] Configure rate limiting
- [ ] Set up monitoring for login attempts
- [ ] Configure admin notifications
- [ ] Test complete authentication flow
- [ ] Test password change enforcement
- [ ] Test account locking mechanism
- [ ] Test password history validation

---

## Troubleshooting

### Middleware not being applied

- Ensure middleware is registered in `app/Http/Kernel.php`
- Check route middleware names match
- Verify routes are in the correct middleware group

### Migrations not running

```bash
php artisan migrate:refresh  # Refresh all migrations
php artisan migrate:rollback # Rollback last batch
php artisan migrate --force  # Force migration in production
```

### Password validation not working

- Check `StrongPassword` rule is imported
- Verify regex patterns in rule
- Test password requirements against rule

### Account not locking

- Verify `account_locked` and `locked_until` fields exist
- Check `failed_login_attempts` is being incremented
- Review SecurityService::handleFailedLogin() logic
