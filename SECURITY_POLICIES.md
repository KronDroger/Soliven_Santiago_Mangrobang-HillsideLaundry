# Security Policies Implementation Guide

This document outlines the security policies implemented in the Hillside Laundry Shop application, covering password policies, login attempt tracking, and data handling.

## Overview

The application now includes comprehensive security features to protect user accounts and data:

1. **Password Policy** - Enforces strong passwords with regular updates
2. **Login Attempt Policy** - Tracks failed attempts and locks accounts
3. **Data Handling Policy** - Ensures sensitive data encryption and access control

---

## 1. Password Policy

### Strong Password Requirements

All passwords must meet these requirements (checked on registration and reset):

- **Minimum Length**: 8 characters
- **Uppercase Letters**: At least one (A-Z)
- **Lowercase Letters**: At least one (a-z)
- **Numbers**: At least one (0-9)
- **Special Characters**: At least one (!@#$%^&*()_+-=[]{};\':\"\\|,.<>/?）

### Password Validation

Validation is enforced using the `StrongPassword` rule:

```php
new StrongPassword(8, true, true, true, true)
```

### Periodic Password Updates

- **Password Expiry**: 90 days
- **Force Change**: Admins can require users to change password before next login
- **Change Notification**: Users are warned when password is 7 or fewer days from expiry
- **Database Field**: `password_must_change_at`

### Password History

- **Tracked Records**: Last 10 passwords stored
- **Reuse Prevention**: Users cannot reuse last 5 passwords
- **Storage**: Hashed in `password_histories` table
- **Cleanup**: Automatic cleanup keeps only last 10 records

### Related Models & Services

- **Model**: `App\Models\PasswordHistory`
- **Service**: `App\Services\SecurityService::updateUserPassword()`
- **Validation Rule**: `App\Rules\StrongPassword`

---

## 2. Login Attempt Policy

### Failed Attempt Tracking

All login attempts are recorded in the `login_attempts` table:

```php
- email: User's email address
- user_id: Associated user ID (nullable for non-existent users)
- ip_address: IP address of attempt
- user_agent: Browser/client information
- successful: Whether login succeeded
- reason: Failure reason (e.g., 'invalid_password', 'account_locked', 'otp_expired')
- created_at: Timestamp of attempt
```

### Account Locking

**Thresholds**:
- **Max Attempts**: 5 failed login attempts
- **Time Window**: 15 minutes
- **Lockout Duration**: 30 minutes

**Lock Behavior**:
- Automatic lock after 5 failed attempts within 15 minutes
- Account remains locked for 30 minutes
- Lock is automatically released after timeout
- Manual unlock available for admins

**Database Fields**:
- `account_locked` (boolean): Current lock status
- `locked_until` (timestamp): When lock expires
- `failed_login_attempts` (int): Count of failed attempts

### Brute Force Detection

Multiple checks prevent brute force attacks:

1. **Per-Email Attempts**: Tracks failed attempts per email address
2. **Per-IP Attempts**: Tracks failed attempts from same IP
3. **IP Reputation**: Can block IPs with excessive failed attempts

**Methods** (in `SecurityService`):
```php
SecurityService::getFailedAttemptsForEmail($email)
SecurityService::getFailedAttemptsForIp($ipAddress)
SecurityService::isSuspiciousIp($ipAddress, $threshold = 20)
```

### Related Models & Services

- **Model**: `App\Models\LoginAttempt`
- **Service**: `App\Services\SecurityService`
- **Methods**:
  - `recordLoginAttempt()` - Record attempt
  - `handleFailedLogin()` - Increment counter
  - `handleSuccessfulLogin()` - Reset counter

---

## 3. Data Handling Policy

### Sensitive Data Encryption

#### Passwords

- **Algorithm**: Bcrypt hashing (Laravel default)
- **Configuration**: `config/hashing.php`
- **Salted**: Automatically salted by Bcrypt

#### OTP (One-Time Passwords)

- **Storage**: Plain text (acceptable for temporary codes)
- **Expiry**: 10 minutes
- **Transport**: Sent via email notification

#### Password Reset Tokens

- **Storage**: SHA-256 hashed
- **Expiry**: 60 minutes
- **Comparison**: Timing-safe comparison using `hash_equals()`

#### Trusted Device Tokens

- **Storage**: Plain text in database
- **Generation**: 32 bytes of random data (64 hex chars)
- **Expiry**: 30 days
- **Transport**: Sent in response, then stored in cookies

### Access Control

#### User Roles

- **Admin**: Full access, can bypass OTP
- **Staff**: Standard access with OTP requirement

#### Protected Routes

Routes requiring authentication should be protected with:

```php
Route::middleware('auth')->group(function () {
    // Protected routes
});
```

#### Password Change Enforcement

The `EnforcePasswordChange` middleware enforces password updates:

```php
Route::middleware(['auth', 'password.change.enforce'])->group(function () {
    // Routes requiring password change
});
```

#### Field Visibility

Sensitive fields are hidden in API responses:

```php
protected $hidden = [
    'password',
    'otp',
    'login_attempt_id',
    'trusted_device_token',
    'password_reset_token'
];
```

---

## 4. Implementation Details

### Security Service

The `SecurityService` class centralizes all security operations:

```php
// Password validation
SecurityService::validatePasswordStrength($password)

// Login tracking
SecurityService::recordLoginAttempt($user, $email, $successful, $reason)
SecurityService::handleFailedLogin($user, $reason)
SecurityService::handleSuccessfulLogin($user)

// Password management
SecurityService::updateUserPassword($user, $newPassword)
SecurityService::passwordExistsInHistory($user, $plainPassword)
SecurityService::getPasswordExpiryStatus($user)

// Account locking
SecurityService::getFailedAttemptsForEmail($email)
SecurityService::getFailedAttemptsForIp($ipAddress)
SecurityService::isSuspiciousIp($ipAddress, $threshold)

// Cleanup
SecurityService::cleanupOldLoginAttempts($daysToKeep)
```

### User Model Methods

New methods added to the `User` model:

```php
// Account locking
$user->isLocked()
$user->incrementFailedAttempts()
$user->resetFailedAttempts()
$user->lock($durationMinutes = 30)
$user->unlock()

// Password policies
$user->mustChangePassword()
$user->updatePassword($newPassword)
$user->requirePasswordChange($daysUntilRequired = 90)
$user->isPasswordExpired($maxDaysBeforeExpiry = 90)
$user->getDaysUntilPasswordExpiry($maxDaysBeforeExpiry = 90)

// Relationships
$user->loginAttempts()
$user->passwordHistories()
```

### Controllers Updated

#### AuthController

- Added account lock checking in `login()`
- Added failed attempt tracking
- Added successful login handling
- Updated `register()` to use strong password validation

#### ForgotPasswordController

- Updated `resetPassword()` to use strong password validation
- Added password history checking
- Uses `SecurityService` for password updates

#### ChangePasswordController (NEW)

- Allows authenticated users to change password
- Validates current password
- Enforces strong password requirements
- Tracks password history
- Provides password policy information

### Migrations

Three new migrations added:

1. **`2025_01_09_000000_add_security_policies_to_users_table.php`**
   - Adds security fields to users table
   - Fields: `account_locked`, `failed_login_attempts`, `locked_until`, `password_last_changed`, `password_must_change_at`

2. **`2025_01_09_000001_create_login_attempts_table.php`**
   - Creates login attempt tracking table
   - Records all login attempts (success and failure)

3. **`2025_01_09_000002_create_password_histories_table.php`**
   - Creates password history table
   - Stores hashed passwords for reuse prevention

---

## 5. Configuration Constants

Security constants are defined in `SecurityService`:

```php
const MAX_LOGIN_ATTEMPTS = 5;                      // Failed attempts before lock
const LOCKOUT_DURATION_MINUTES = 30;              // Lock duration
const PASSWORD_EXPIRY_DAYS = 90;                  // Days before password expires
const PASSWORD_HISTORY_COUNT = 5;                 // Passwords to prevent reuse
const PASSWORD_MIN_LENGTH = 8;                    // Minimum password length
const FAILED_ATTEMPT_WINDOW_MINUTES = 15;         // Time window for attempt counting
```

These can be adjusted by modifying the `SecurityService` class.

---

## 6. Usage Examples

### Register with Strong Password

```php
POST /register
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "SecureP@ss123",
    "password_confirmation": "SecureP@ss123"
}
```

### Login and Attempt Tracking

```php
// Successful login
POST /login
{
    "email": "john@example.com",
    "password": "SecureP@ss123"
}

// Track in database (successful = true, reason = null)

// Failed login (wrong password)
// Track in database (successful = false, reason = 'invalid_password')
// Increment failed_login_attempts counter
// Lock account after 5 attempts
```

### Change Password

```php
POST /change-password
{
    "current_password": "SecureP@ss123",
    "new_password": "NewSecureP@ss456",
    "new_password_confirmation": "NewSecureP@ss456"
}
```

### Get Password Policy

```php
GET /password-policy

Response:
{
    "success": true,
    "policy": {
        "min_length": 8,
        "require_uppercase": true,
        "require_lowercase": true,
        "require_numbers": true,
        "require_symbols": true,
        "expiry_days": 90,
        "history_count": 5,
        "requirements": [...]
    },
    "user": {
        "password_expires_in": 45,
        "password_expired": false,
        "must_change_password": false
    }
}
```

---

## 7. Admin Functions

### Force Password Change

```php
// Admin interface to require password change
$user->requirePasswordChange($daysUntilRequired = 90);
```

### Unlock Account

```php
// Admin interface to unlock account
$user->unlock();
```

### View Login History

```php
$history = SecurityService::getUserLoginHistory($user, $limit = 10);
$suspicious = SecurityService::getSuspiciousActivity($user, $hoursBack = 24);
```

---

## 8. Maintenance

### Database Cleanup

Clean up old login attempts (older than 90 days):

```php
// Run in a scheduled task (Kernel.php)
SecurityService::cleanupOldLoginAttempts(90);
```

### Password History Cleanup

Automatic cleanup happens on every password change (keeps last 10 records).

---

## 9. Security Best Practices

1. **Remove Debug Info**: Remove `debug_otp` from API responses in production
2. **Use HTTPS**: Always use HTTPS for authentication endpoints
3. **Session Security**: Configure session settings in `config/session.php`
4. **Rate Limiting**: Implement additional rate limiting on auth endpoints
5. **Monitoring**: Monitor `login_attempts` table for suspicious patterns
6. **Notifications**: Send alerts for unusual login activity
7. **Backups**: Regularly backup password history table
8. **Audit Logs**: Log all password changes and admin actions

---

## 10. Troubleshooting

### Account Locked

**Problem**: User cannot login - "account has been locked"

**Solution**:
1. Wait 30 minutes for automatic unlock, OR
2. Admin calls `$user->unlock()` to unlock immediately

### Weak Password Rejected

**Problem**: Password doesn't meet requirements

**Solution**: Ensure password contains:
- ✓ At least 8 characters
- ✓ At least one uppercase letter
- ✓ At least one lowercase letter
- ✓ At least one number
- ✓ At least one special character

### Cannot Reuse Old Password

**Problem**: "Password was recently used"

**Solution**: Choose a completely new password not used in the last 5 changes

### Password Reset Token Expired

**Problem**: "Password reset link has expired"

**Solution**: Request a new password reset link (valid for 60 minutes)

---

## 11. Routes to Configure

Add these routes to your `routes/web.php` or `routes/api.php`:

```php
// Password management
Route::middleware('auth')->group(function () {
    Route::get('/change-password', [ChangePasswordController::class, 'show'])->name('change-password');
    Route::post('/change-password', [ChangePasswordController::class, 'update']);
    Route::get('/password-policy', [ChangePasswordController::class, 'getPolicyInfo']);
});

// Apply to protected routes
Route::middleware(['auth', 'password.change.enforce'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    // Other protected routes
});
```

---

## 12. Additional Features

### Email Notifications

Consider sending notifications for:
- Password expires in 7 days
- Password changed successfully
- Account locked
- Unusual login activity
- Successful login from new device

### Two-Factor Authentication

The OTP system provides a basic form of 2FA. Consider enhancing with:
- Authenticator apps (TOTP)
- SMS-based OTP
- Security keys (WebAuthn)

### Session Management

- Implement session timeout for inactive users
- Track concurrent sessions
- Allow users to view and manage active sessions
- Invalidate all sessions on password change

---

## Questions or Issues?

For implementation questions or issues, refer to the code comments and docstrings in:
- `App\Services\SecurityService`
- `App\Models\User`
- `App\Models\LoginAttempt`
- `App\Models\PasswordHistory`
- `App\Rules\StrongPassword`
- `App\Http\Controllers\Auth\*`
