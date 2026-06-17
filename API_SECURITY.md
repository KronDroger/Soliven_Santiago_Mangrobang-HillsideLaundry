# Security API Documentation

Complete API documentation for security features in Hillside Laundry Shop application.

## Authentication Endpoints

### 1. Register User

**Endpoint**: `POST /register`

**Description**: Register a new user with email verification via OTP.

**Request Body**:
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "SecureP@ss123",
    "password_confirmation": "SecureP@ss123"
}
```

**Password Requirements**:
- Minimum 8 characters
- At least one uppercase letter
- At least one lowercase letter
- At least one number
- At least one special character

**Response** (201 Created):
```json
{
    "success": true,
    "message": "Registration successful! Please check your email for OTP verification.",
    "user_id": 1,
    "email": "john@example.com",
    "debug_otp": 123456
}
```

**Error Response** (422 Unprocessable Entity):
```json
{
    "errors": {
        "email": ["The email has already been taken."],
        "password": ["The password must contain at least one special character..."]
    }
}
```

---

### 2. Verify Registration OTP

**Endpoint**: `POST /verify-otp`

**Description**: Verify email address with OTP received during registration.

**Request Body**:
```json
{
    "email": "john@example.com",
    "otp": "123456"
}
```

**Response** (200 OK):
```json
{
    "success": true,
    "message": "OTP Success verification! Your email has been verified successfully.",
    "redirect_url": "/login?verified=1&message=..."
}
```

**Error Response** (400 Bad Request):
```json
{
    "success": false,
    "error": "Invalid OTP code."
}
```

**Possible Errors**:
- "OTP has expired. Please request a new one."
- "Invalid OTP code."
- "Email is already verified."

---

### 3. Resend Registration OTP

**Endpoint**: `POST /resend-otp`

**Description**: Request a new OTP for email verification.

**Request Body**:
```json
{
    "email": "john@example.com"
}
```

**Response** (200 OK):
```json
{
    "success": true,
    "message": "New OTP sent to your email!"
}
```

---

### 4. Login (Step 1 - Send OTP)

**Endpoint**: `POST /login`

**Description**: Verify credentials and send OTP for login verification.

**Request Body**:
```json
{
    "email": "john@example.com",
    "password": "SecureP@ss123",
    "g-recaptcha-response": "token..."
}
```

**Response** (200 OK - Regular User):
```json
{
    "success": true,
    "message": "OTP sent to your email. Please verify to complete login.",
    "login_attempt_id": "login_xyz123...",
    "email": "john@example.com",
    "debug_otp": 123456
}
```

**Response** (200 OK - Admin):
```json
{
    "success": true,
    "message": "Admin login successful!",
    "redirect_url": "/dashboard",
    "is_admin": true
}
```

**Error Response** (403 Forbidden - Account Locked):
```json
{
    "success": false,
    "error": "Your account has been locked due to multiple failed login attempts. Please try again in 28 minutes."
}
```

**Error Response** (401 Unauthorized):
```json
{
    "success": false,
    "error": "Invalid credentials"
}
```

**Error Response** (403 Forbidden - Password Expired):
```json
{
    "success": false,
    "error": "Your password must be updated. Please reset your password.",
    "redirect_url": "/forgot-password"
}
```

---

### 5. Verify Login OTP (Step 2)

**Endpoint**: `POST /verify-login-otp`

**Description**: Verify OTP sent during login.

**Request Body**:
```json
{
    "email": "john@example.com",
    "otp": "123456",
    "login_attempt_id": "login_xyz123...",
    "remember_device": true
}
```

**Response** (200 OK):
```json
{
    "success": true,
    "message": "Login successful!",
    "redirect_url": "/dashboard"
}
```

**Error Response** (400 Bad Request):
```json
{
    "success": false,
    "error": "Invalid OTP code"
}
```

---

### 6. Resend Login OTP

**Endpoint**: `POST /resend-login-otp`

**Description**: Request a new OTP for login verification.

**Request Body**:
```json
{
    "email": "john@example.com",
    "login_attempt_id": "login_xyz123..."
}
```

**Response** (200 OK):
```json
{
    "success": true,
    "message": "New OTP sent to your email!",
    "login_attempt_id": "login_xyz123...",
    "debug_otp": 123456
}
```

---

## Password Management Endpoints

### 7. Request Password Reset

**Endpoint**: `POST /forgot-password`

**Description**: Request a password reset link via email.

**Request Body**:
```json
{
    "email": "john@example.com"
}
```

**Response** (200 OK):
```json
{
    "message": "If an account exists with this email, you will receive a password reset link."
}
```

**Note**: Response is the same whether account exists or not (for security).

---

### 8. Reset Password

**Endpoint**: `POST /reset-password`

**Description**: Reset password using reset token from email.

**Request Body**:
```json
{
    "email": "john@example.com",
    "token": "abc123def456...",
    "password": "NewSecureP@ss456",
    "password_confirmation": "NewSecureP@ss456"
}
```

**Password Requirements**:
- Minimum 8 characters
- At least one uppercase letter
- At least one lowercase letter
- At least one number
- At least one special character
- Cannot be same as last 5 passwords

**Response** (200 OK):
```json
{
    "message": "Password reset successfully! You can now login with your new password.",
    "redirect_url": "/login"
}
```

**Error Response** (422 Unprocessable Entity):
```json
{
    "success": false,
    "error": "You cannot reuse one of your last 5 passwords. Please choose a different password."
}
```

**Error Response** (400 Bad Request):
```json
{
    "error": "Password reset link has expired. Please request a new one."
}
```

---

### 9. Change Password (Authenticated)

**Endpoint**: `POST /change-password`

**Authentication**: Required (Bearer token or session cookie)

**Description**: Allow authenticated user to change their current password.

**Request Body**:
```json
{
    "current_password": "SecureP@ss123",
    "new_password": "NewSecureP@ss456",
    "new_password_confirmation": "NewSecureP@ss456"
}
```

**Password Requirements**:
- Minimum 8 characters
- At least one uppercase letter
- At least one lowercase letter
- At least one number
- At least one special character
- Cannot be same as current password
- Cannot be same as last 5 passwords

**Response** (200 OK):
```json
{
    "success": true,
    "message": "Password changed successfully!"
}
```

**Error Response** (422 Unprocessable Entity):
```json
{
    "success": false,
    "errors": {
        "current_password": ["Current password is incorrect."],
        "new_password": ["Password must be at least 8 characters long"]
    }
}
```

---

### 10. Get Password Policy

**Endpoint**: `GET /password-policy`

**Authentication**: Required

**Description**: Get password policy requirements and user's password status.

**Response** (200 OK):
```json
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
        "requirements": [
            "Minimum 8 characters",
            "At least one uppercase letter (A-Z)",
            "At least one lowercase letter (a-z)",
            "At least one number (0-9)",
            "At least one special character (!@#$%^&*()_+-=[]{};\':\"\\|,.<>/?"
        ]
    },
    "user": {
        "password_expires_in": 45,
        "password_expired": false,
        "must_change_password": false
    }
}
```

---

### 11. Change Password Form (Web)

**Endpoint**: `GET /change-password`

**Authentication**: Required

**Description**: Display password change form.

**Response**: HTML form with password requirements

---

## Session Endpoints

### 12. Get Current User

**Endpoint**: `GET /user`

**Authentication**: Required

**Description**: Get information about currently authenticated user.

**Response** (200 OK):
```json
{
    "success": true,
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "staff",
        "verified": true
    }
}
```

---

### 13. Logout

**Endpoint**: `POST /logout`

**Authentication**: Required

**Description**: End user session and logout.

**Request Body**:
```json
{}
```

**Response** (200 OK):
```json
{
    "success": true,
    "message": "Successfully logged out",
    "redirect_url": "/login"
}
```

---

## Error Codes

### Authentication Errors

| Code | Error | Cause |
|------|-------|-------|
| 401 | Invalid credentials | Wrong email or password |
| 403 | Account locked | Too many failed login attempts |
| 403 | Password expired | Password must be changed |
| 422 | OTP expired | OTP validation time exceeded |
| 422 | Invalid OTP | Incorrect OTP code |
| 404 | User not found | Email doesn't exist |

### Validation Errors

| Code | Error | Cause |
|------|-------|-------|
| 422 | Password too short | Less than 8 characters |
| 422 | No uppercase letter | Missing A-Z |
| 422 | No lowercase letter | Missing a-z |
| 422 | No number | Missing 0-9 |
| 422 | No special character | Missing special chars |
| 422 | Password reused | Used within last 5 changes |

### Server Errors

| Code | Error | Cause |
|------|-------|-------|
| 500 | Server error | Internal server error |
| 503 | Captcha unavailable | Captcha service down |

---

## Rate Limiting

### Recommended Rate Limits

```
POST /register - 5 requests/hour per email
POST /login - 10 requests/hour per email
POST /verify-login-otp - 20 requests/hour per user
POST /forgot-password - 5 requests/hour per email
POST /reset-password - 5 requests/hour per email
POST /change-password - 10 requests/hour per user
```

---

## Examples

### Complete Registration Flow

```bash
# Step 1: Register
curl -X POST http://localhost/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "SecureP@ss123",
    "password_confirmation": "SecureP@ss123"
  }'

# Response includes debug_otp: 123456

# Step 2: Verify OTP
curl -X POST http://localhost/verify-otp \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "otp": "123456"
  }'
```

### Complete Login Flow

```bash
# Step 1: Login (send OTP)
curl -X POST http://localhost/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "SecureP@ss123",
    "g-recaptcha-response": "token..."
  }'

# Response includes login_attempt_id and debug_otp

# Step 2: Verify OTP
curl -X POST http://localhost/verify-login-otp \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "otp": "123456",
    "login_attempt_id": "login_xyz...",
    "remember_device": true
  }'
```

### Password Reset Flow

```bash
# Step 1: Request reset
curl -X POST http://localhost/forgot-password \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com"
  }'

# User receives email with token

# Step 2: Reset password
curl -X POST http://localhost/reset-password \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "token": "abc123...",
    "password": "NewSecureP@ss456",
    "password_confirmation": "NewSecureP@ss456"
  }'
```

### Change Password (as authenticated user)

```bash
curl -X POST http://localhost/change-password \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token}" \
  -d '{
    "current_password": "SecureP@ss123",
    "new_password": "NewSecureP@ss456",
    "new_password_confirmation": "NewSecureP@ss456"
  }'
```

---

## Security Notes

1. **Debug OTP**: Remove `debug_otp` from responses in production
2. **HTTPS**: Always use HTTPS for authentication endpoints
3. **Token Expiry**: 
   - OTP: 10 minutes
   - Password Reset: 60 minutes
   - Trusted Device: 30 days
4. **Rate Limiting**: Implement per IP and per user limits
5. **Captcha**: Required on login and registration
6. **CSRF**: Include CSRF token in all POST requests (via `@csrf` in forms)
7. **Logging**: All failed attempts are logged for security monitoring

---

## Integration Examples

### JavaScript/Fetch

```javascript
// Register
async function register(name, email, password) {
    const response = await fetch('/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            name,
            email,
            password,
            password_confirmation: password
        })
    });
    return response.json();
}

// Verify OTP
async function verifyOtp(email, otp) {
    const response = await fetch('/verify-otp', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, otp })
    });
    return response.json();
}
```

### Axios

```javascript
import axios from 'axios';

const apiClient = axios.create({
    baseURL: 'http://localhost',
    headers: { 'Content-Type': 'application/json' }
});

// Register
const register = (name, email, password) => 
    apiClient.post('/register', {
        name,
        email,
        password,
        password_confirmation: password
    });

// Change Password
const changePassword = (currentPassword, newPassword) =>
    apiClient.post('/change-password', {
        current_password: currentPassword,
        new_password: newPassword,
        new_password_confirmation: newPassword
    });
```

### Python/Requests

```python
import requests

BASE_URL = 'http://localhost'

# Register
def register(name, email, password):
    response = requests.post(f'{BASE_URL}/register', json={
        'name': name,
        'email': email,
        'password': password,
        'password_confirmation': password
    })
    return response.json()

# Change Password
def change_password(token, current_password, new_password):
    headers = {'Authorization': f'Bearer {token}'}
    response = requests.post(f'{BASE_URL}/change-password', 
        headers=headers,
        json={
            'current_password': current_password,
            'new_password': new_password,
            'new_password_confirmation': new_password
        }
    )
    return response.json()
```

---

## Support

For issues or questions about security features:
1. Check the SECURITY_POLICIES.md documentation
2. Review SecurityService class documentation
3. Check User model methods
4. Review LoginAttempt and PasswordHistory models
