<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Laundry Shop</title>
    @php($recaptchaVersion = strtolower((string) config('services.recaptcha.version', 'v2')))
    @if (filled(config('services.recaptcha.site_key')))
        @if ($recaptchaVersion === 'v3')
            <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}" async defer></script>
        @else
            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        @endif
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;    /* Professional blue */
            --secondary: #64748b;  /* Neutral gray */
            --success: #10b981;    /* Success green */
            --danger: #ef4444;     /* Error red */
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }

        .card-body {
            padding: 2.5rem;
        }

        .card-header {
            background: var(--primary);
            color: white;
            text-align: center;
            padding: 2rem;
            border: none;
        }

        .logo {
            width: 64px;
            height: 64px;
            margin-bottom: 1rem;
            filter: brightness(0) invert(1);
        }

        .form-label {
            font-weight: 600;
            color: var(--secondary);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.2s ease;
            background: #ffffff;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            background: #ffffff;
        }

        .input-group-text {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: var(--secondary);
        }

        .form-control.with-icon {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            border-radius: 12px;
            padding: 0.875rem 1.5rem;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--secondary);
            color: var(--secondary);
            border-radius: 12px;
            padding: 0.875rem 1.5rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-outline:hover {
            background: var(--secondary);
            border-color: var(--secondary);
            color: white;
            transform: translateY(-1px);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.25rem;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
        }

        .alert-info {
            background: #eff6ff;
            color: #1e40af;
        }

        .step-indicator {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .step {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--secondary);
            transition: all 0.3s ease;
        }

        .step.active {
            background: var(--primary);
            color: white;
            transform: scale(1.1);
        }

        .step-line {
            width: 60px;
            height: 2px;
            background: #e2e8f0;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }

        .step-line.active {
            background: var(--primary);
        }

        .otp-input {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.5rem;
            font-family: 'Courier New', monospace;
        }

        .countdown {
            font-weight: 600;
            color: var(--danger);
            font-size: 0.875rem;
        }

        .resend-otp {
            color: var(--primary);
            font-weight: 600;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .resend-otp:hover {
            color: #1d4ed8;
        }

        .resend-otp:disabled {
            color: var(--secondary);
            cursor: not-allowed;
        }

        .form-check-input {
            width: 1.1em;
            height: 1.1em;
            margin-top: 0.15em;
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .link:hover {
            color: #1d4ed8;
        }

        .status-text {
            font-size: 0.875rem;
            color: var(--secondary);
            text-align: center;
            padding: 0.75rem;
            background: #f8fafc;
            border-radius: 8px;
            margin: 1rem 0;
        }

        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }

        #otpSection {
            display: none;
        }

        /* Improved focus states for accessibility */
        .btn:focus,
        .form-control:focus,
        .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Smooth transitions */
        * {
            transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        }
    </style>
</head>
<body>

<div class="card shadow-lg" style="width: 420px;">
    <div class="card-header">
        <img src="https://cdn-icons-png.flaticon.com/512/859/859271.png" alt="Laundry Shop" class="logo">
        <h4 class="mb-2 fw-bold">Welcome Back</h4>
        <p class="mb-0 opacity-90">Sign in to your account</p>
    </div>
    <div class="card-body">

        <!-- Step Indicator -->
        <div class="step-indicator">
            <div class="step active" id="step1">1</div>
            <div class="step-line" id="stepLine"></div>
            <div class="step" id="step2">2</div>
        </div>

        <!-- Step 1: Login Form -->
        <div id="loginSection">
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            @if (session('verified'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i> {{ session('verified') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ $errors->first() }}
                </div>
            @endif

            <form id="loginForm" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input id="email" type="email" name="email" class="form-control with-icon" 
                               value="{{ old('email') }}" required autofocus placeholder="Enter your email">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input id="password" type="password" name="password" class="form-control with-icon" 
                               required placeholder="Enter your password">
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input id="remember" type="checkbox" name="remember" class="form-check-input">
                        <label for="remember" class="form-check-label small">Remember me</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="link small">Forgot password?</a>
                </div>

                @if (filled(config('services.recaptcha.site_key')) && $recaptchaVersion !== 'v3')
                    <div class="mb-3 d-flex justify-content-center">
                        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                    </div>
                @endif

                <!-- Login Messages -->
                <div id="loginMessages"></div>

                <button type="submit" class="btn btn-primary w-100 py-3" id="loginBtn">
                    <span class="spinner-border spinner-border-sm me-2 d-none" id="loginSpinner"></span>
                    Continue to OTP
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <p class="mb-0 small text-secondary">Don't have an account? 
                    <a href="{{ route('register') }}" class="link">Create account</a>
                </p>
            </div>
        </div>

        <!-- Step 2: OTP Verification -->
        <div id="otpSection">
            <div class="text-center mb-4">
                <h5 class="fw-bold text-primary mb-3">Verify Your Identity</h5>
                <p class="text-secondary mb-1">We sent a 6-digit code to:</p>
                <p class="fw-bold text-primary mb-3" id="userEmailDisplay"></p>
                <div class="status-text">
                    <i class="fas fa-shield-alt me-2"></i>Secure verification required
                </div>
            </div>

            <form id="otpForm" method="POST">
                @csrf
                <input type="hidden" id="verifyEmail" name="email">
                <input type="hidden" id="loginAttemptId" name="login_attempt_id">
                
                <div class="mb-4">
                    <label for="otp" class="form-label">Verification Code</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                        <input id="otp" type="text" name="otp" class="form-control otp-input with-icon" 
                               placeholder="000000" maxlength="6" required pattern="[0-9]{6}">
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input id="rememberDevice" type="checkbox" name="remember_device" class="form-check-input">
                        <label for="rememberDevice" class="form-check-label small">
                            Trust this device for 30 days
                        </label>
                    </div>
                </div>

                <div class="mb-4 text-center">
                    <p class="mb-2 small text-secondary">Didn't receive the code?</p>
                    <span class="resend-otp" id="resendOtpBtn" onclick="resendLoginOTP()">Resend OTP</span>
                    <p class="small countdown mt-2" id="countdown">02:00</p>
                </div>

                <!-- OTP Verification Messages -->
                <div id="otpMessages"></div>

                <button type="submit" class="btn btn-primary w-100 py-3" id="verifyBtn">
                    <span class="spinner-border spinner-border-sm me-2 d-none" id="verifySpinner"></span>
                    Verify & Continue
                </button>
            </form>

            <button type="button" class="btn btn-outline w-100 mt-3 py-3" onclick="backToLogin()">
                <i class="fas fa-arrow-left me-2"></i>Back to Login
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ... (keep all your existing JavaScript code exactly the same) ...
// The JavaScript functionality remains unchanged, only CSS was updated
const hasRecaptcha = {{ filled(config('services.recaptcha.site_key')) ? 'true' : 'false' }};
const recaptchaVersion = @json(strtolower((string) config('services.recaptcha.version', 'v2')));
const recaptchaSiteKey = @json(config('services.recaptcha.site_key'));
let countdownInterval;
let timeLeft = 120;

function formatTime(seconds) {
    const minutes = Math.floor(seconds / 60);
    const remainingSeconds = seconds % 60;
    return `${minutes.toString().padStart(2, '0')}:${remainingSeconds.toString().padStart(2, '0')}`;
}

function startCountdown() {
    const countdownElement = document.getElementById('countdown');
    const resendBtn = document.getElementById('resendOtpBtn');
    
    countdownElement.textContent = formatTime(timeLeft);
    resendBtn.style.pointerEvents = 'none';
    resendBtn.style.opacity = '0.6';
    
    countdownInterval = setInterval(() => {
        timeLeft--;
        countdownElement.textContent = formatTime(timeLeft);
        
        if (timeLeft <= 0) {
            clearInterval(countdownInterval);
            countdownElement.textContent = 'Code expired';
            countdownElement.className = 'small countdown text-danger';
            resendBtn.style.pointerEvents = 'auto';
            resendBtn.style.opacity = '1';
        }
    }, 1000);
}

function resetCountdown() {
    clearInterval(countdownInterval);
    timeLeft = 120;
    const countdownElement = document.getElementById('countdown');
    const resendBtn = document.getElementById('resendOtpBtn');
    
    countdownElement.textContent = formatTime(timeLeft);
    countdownElement.className = 'small countdown';
    resendBtn.style.pointerEvents = 'none';
    resendBtn.style.opacity = '0.6';
    startCountdown();
}

function showMessage(elementId, message, type) {
    const element = document.getElementById(elementId);
    const icon = type === 'success' ? 'fa-check-circle' : 
                 type === 'warning' ? 'fa-exclamation-triangle' : 'fa-exclamation-circle';
    
    element.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show">
        <i class="fas ${icon} me-2"></i> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;
    
    if (type === 'success') {
        setTimeout(() => {
            const alert = element.querySelector('.alert');
            if (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    }
}

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
           '{{ csrf_token() }}';
}

function executeRecaptcha(action) {
    return new Promise((resolve, reject) => {
        if (!window.grecaptcha || typeof grecaptcha.ready !== 'function' || typeof grecaptcha.execute !== 'function') {
            reject(new Error('reCAPTCHA is not available'));
            return;
        }

        grecaptcha.ready(() => {
            grecaptcha.execute(recaptchaSiteKey, { action })
                .then(resolve)
                .catch(reject);
        });
    });
}

function resetV2Recaptcha() {
    if (hasRecaptcha && recaptchaVersion !== 'v3' && window.grecaptcha && typeof grecaptcha.reset === 'function') {
        grecaptcha.reset();
    }
}

function showOTPSection(email, loginAttemptId, debugOtp = null) {
    document.getElementById('loginSection').style.display = 'none';
    document.getElementById('otpSection').style.display = 'block';
    document.getElementById('step1').classList.remove('active');
    document.getElementById('step2').classList.add('active');
    document.getElementById('stepLine').classList.add('active');
    
    document.getElementById('userEmailDisplay').textContent = email;
    document.getElementById('verifyEmail').value = email;
    document.getElementById('loginAttemptId').value = loginAttemptId;
    
    if (debugOtp) {
        document.getElementById('otp').value = debugOtp;
        console.log('🔧 DEBUG: Auto-filled OTP:', debugOtp);
        showMessage('otpMessages', `DEBUG: OTP auto-filled for testing: ${debugOtp}`, 'info');
    }
    
    document.getElementById('otp').focus();
    startCountdown();
}

function backToLogin() {
    document.getElementById('loginSection').style.display = 'block';
    document.getElementById('otpSection').style.display = 'none';
    document.getElementById('step1').classList.add('active');
    document.getElementById('step2').classList.remove('active');
    document.getElementById('stepLine').classList.remove('active');
    clearInterval(countdownInterval);
    
    document.getElementById('loginMessages').innerHTML = '';
    document.getElementById('otpMessages').innerHTML = '';
}

// Form event listeners remain the same
// Form event listeners remain the same
document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const loginBtn = document.getElementById('loginBtn');
    const spinner = document.getElementById('loginSpinner');
    
    loginBtn.disabled = true;
    spinner.classList.remove('d-none');
    const email = document.getElementById('email').value;
    
    try {
        const formData = new FormData(this);

        if (hasRecaptcha) {
            if (recaptchaVersion === 'v3') {
                const recaptchaToken = await executeRecaptcha('login');
                formData.set('g-recaptcha-response', recaptchaToken);
            } else {
                const v2Token = formData.get('g-recaptcha-response');
                if (!v2Token) {
                    showMessage('loginMessages', 'Please complete the captcha challenge before logging in.', 'danger');
                    loginBtn.disabled = false;
                    spinner.classList.add('d-none');
                    return;
                }
            }
        }

        const response = await fetch('/login', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'Accept': 'application/json'
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (response.ok) {
            // ✅ ADMIN BYPASS: Check if it's admin or superadmin login
            if (data.is_admin || ['admin', 'superadmin'].includes(data.role)) {
                showMessage('loginMessages', data.message || 'Privileged user login successful!', 'success');
                // Redirect privileged users directly to dashboard
                setTimeout(() => {
                    window.location.href = data.redirect_url || '/dashboard';
                }, 1000);
            } else {
                // Regular user OTP flow
                showMessage('loginMessages', data.message || 'OTP sent to your email!', 'success');
                showOTPSection(data.email || email, data.login_attempt_id, data.debug_otp);
            }
        } else {
            const errorMsg = data.errors ? Object.values(data.errors).flat().join('<br>') : 
                           data.message || data.error || 'Login failed. Please try again.';
            showMessage('loginMessages', errorMsg, 'danger');
            resetV2Recaptcha();
        }
    } catch (error) {
        showMessage('loginMessages', 'Network error. Please check your connection and try again.', 'danger');
        resetV2Recaptcha();
    } finally {
        loginBtn.disabled = false;
        spinner.classList.add('d-none');
    }
});

document.getElementById('otpForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const verifyBtn = document.getElementById('verifyBtn');
    const spinner = document.getElementById('verifySpinner');
    
    verifyBtn.disabled = true;
    spinner.classList.remove('d-none');

    const email = document.getElementById('verifyEmail').value;
    const otp = document.getElementById('otp').value;
    const loginAttemptId = document.getElementById('loginAttemptId').value;
    const rememberDevice = document.getElementById('rememberDevice').checked;
    
    console.log('=== OTP VERIFICATION ATTEMPT ===');
    console.log('Email:', email);
    console.log('OTP Entered:', otp);
    console.log('Login Attempt ID:', loginAttemptId);
    console.log('Remember Device:', rememberDevice);
    
    if (!otp || otp.length !== 6 || !/^\d+$/.test(otp)) {
        console.log('❌ Invalid OTP format');
        showMessage('otpMessages', 'Please enter a valid 6-digit OTP', 'danger');
        verifyBtn.disabled = false;
        spinner.classList.add('d-none');
        return;
    }
    
    try {
        console.log('📤 Sending OTP verification request...');
        
        const response = await fetch('/verify-login-otp', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                email: email,
                otp: otp,
                login_attempt_id: loginAttemptId,
                remember_device: rememberDevice
            })
        });
        
        console.log('📥 Response received');
        console.log('Response status:', response.status);
        console.log('Response OK:', response.ok);
        
        const data = await response.json();
        console.log('Full response data:', data);
        
        if (response.ok) {
            console.log('✅ OTP verification SUCCESS');
            console.log('Server message:', data.message);
            showMessage('otpMessages', data.message || 'Login successful! Redirecting...', 'success');
            
            clearInterval(countdownInterval);
            setTimeout(() => {
                console.log('🔄 Redirecting to:', data.redirect_url || '/dashboard');
                window.location.href = data.redirect_url || '/dashboard';
            }, 1500);
        } else {
            console.log('❌ OTP verification FAILED');
            console.log('Error from server:', data.error || data.message);
            
            let errorMessage = data.error || data.message || 'OTP verification failed';
            
            if (errorMessage.includes('expired')) {
                errorMessage = 'OTP has expired. Please request a new one.';
                console.log('⏰ OTP expired - redirecting to login');
                setTimeout(() => backToLogin(), 3000);
            } else if (errorMessage.includes('Invalid') || errorMessage.includes('invalid')) {
                errorMessage = 'Invalid OTP code. Please check and try again.';
                console.log('❌ Invalid OTP code entered');
            } else if (errorMessage.includes('attempt')) {
                errorMessage = 'Too many failed attempts. Please request a new OTP.';
                console.log('🚫 Too many failed attempts');
            }
            
            showMessage('otpMessages', errorMessage, 'danger');
            document.getElementById('otp').value = '';
            document.getElementById('otp').focus();
        }
    } catch (error) {
        console.error('💥 OTP Verification Error:', error);
        console.error('Error stack:', error.stack);
        showMessage('otpMessages', 'Network error. Please try again.', 'danger');
    } finally {
        console.log('🔄 Resetting button state');
        verifyBtn.disabled = false;
        spinner.classList.add('d-none');
    }
});

async function resendLoginOTP() {
    const email = document.getElementById('verifyEmail').value;
    const loginAttemptId = document.getElementById('loginAttemptId').value;
    const resendBtn = document.getElementById('resendOtpBtn');
    
    resendBtn.style.pointerEvents = 'none';
    resendBtn.style.opacity = '0.6';
    
    try {
        const response = await fetch('/api/resend-login-otp', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ 
                email: email,
                login_attempt_id: loginAttemptId 
            })
        });
        
        const data = await response.json();
        
        if (response.ok) {
            showMessage('otpMessages', data.message || 'New OTP sent!', 'success');
            if (data.login_attempt_id) {
                document.getElementById('loginAttemptId').value = data.login_attempt_id;
            }
            resetCountdown();
            document.getElementById('otp').value = '';
            document.getElementById('otp').focus();
            if (data.debug_otp) {
                document.getElementById('otp').value = data.debug_otp;
                showMessage('otpMessages', `DEBUG: OTP: ${data.debug_otp}`, 'info');
            }
        } else {
            showMessage('otpMessages', data.error || 'Failed to resend OTP', 'danger');
            resendBtn.style.pointerEvents = 'auto';
            resendBtn.style.opacity = '1';
        }
    } catch (error) {
        showMessage('otpMessages', 'Network error. Please try again.', 'danger');
        resendBtn.style.pointerEvents = 'auto';
        resendBtn.style.opacity = '1';
    }
}

// Input event listeners
document.getElementById('otp').addEventListener('input', function(e) {
    this.value = this.value.replace(/\D/g, '');
    if (this.value.length > 6) this.value = this.value.slice(0, 6);
    if (this.value.length === 6) document.getElementById('verifyBtn').focus();
});

['email', 'password', 'otp'].forEach(id => {
    document.getElementById(id).addEventListener('input', function() {
        document.getElementById(id === 'otp' ? 'otpMessages' : 'loginMessages').innerHTML = '';
    });
});

document.getElementById('otp').addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && this.value.length === 6) {
        document.getElementById('otpForm').dispatchEvent(new Event('submit'));
    }
});

document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 Login page loaded successfully');
});
</script>
</body>
</html>