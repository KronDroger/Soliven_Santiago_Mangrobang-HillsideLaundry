<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Laundry Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #c3cfe2);
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .card-body {
            padding: 2rem;
        }

        .form-label {
            font-weight: 600;
            color: #333;
        }

        .btn-success {
            background-color: #153b5fff;
            border: none;
            transition: 0.3s;
        }

        .btn-success:hover {
            background-color: #3da1e4ff;
            transform: scale(1.02);
        }

        .btn-outline-success {
            border-color: #153b5fff;
            color: #153b5fff;
        }

        .btn-outline-success:hover {
            background-color: #153b5fff;
            color: white;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px 15px;
        }

        .text-primary {
            color: #00a3d8 !important;
            font-weight: 700;
        }

        .card-header {
            background: #1d6f9eff;
            color: white;
            text-align: center;
            padding: 1.5rem;
        }

        .logo {
            width: 70px;
            height: 70px;
            margin-bottom: 10px;
            filter: drop-shadow(0 3px 4px rgba(0, 0, 0, 0.2));
        }

        .alert {
            border-radius: 10px;
        }

        .otp-input {
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            letter-spacing: 8px;
        }

        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-weight: bold;
            color: #6c757d;
        }

        .step.active {
            background: #1d6f9eff;
            color: white;
        }

        .step-line {
            flex: 1;
            height: 2px;
            background: #e9ecef;
            margin: 0 5px;
            align-self: center;
        }

        #otpSection {
            display: none;
        }

        .resend-otp {
            cursor: pointer;
            color: #1d6f9eff;
            font-weight: 600;
        }

        .resend-otp:hover {
            text-decoration: underline;
        }

        .countdown {
            color: #dc3545;
            font-weight: 600;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

<div class="card shadow-lg" style="width: 420px;">
    <div class="card-header">
        <img src="https://cdn-icons-png.flaticon.com/512/859/859271.png" alt="Washing Machine Logo" class="logo">
        <h4 class="mb-0">Laundry Shop Registration</h4>
        <p class="text-light mb-0" style="font-size: 0.9rem;">Create your account to get started</p>
    </div>
    <div class="card-body">
        
        <!-- Step Indicator -->
        <div class="step-indicator">
            <div class="step active" id="step1">1</div>
            <div class="step-line"></div>
            <div class="step" id="step2">2</div>
        </div>

        <!-- Step 1: Registration Form -->
        <div id="registrationSection">
            <form id="registrationForm" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input id="name" type="text" name="name" class="form-control" placeholder="Enter your full name" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Confirm your password" required>
                </div>

                <!-- Success and Error Messages -->
                <div id="registrationMessages"></div>

                <button type="submit" class="btn btn-success w-100 mt-3 py-2" id="registerBtn">
                    <span class="spinner-border spinner-border-sm me-2 d-none" id="registerSpinner"></span>
                    Send OTP to Email
                </button>
            </form>

            <div class="text-center mt-3">
                <p class="mb-0">Already have an account? 
                    <a href="{{ route('login') }}" class="text-decoration-none text-primary fw-bold">Login</a>
                </p>
            </div>
        </div>

        <!-- Step 2: OTP Verification -->
        <div id="otpSection">
            <div class="text-center mb-4">
                <h5 class="text-success">Check Your Email!</h5>
                <p class="mb-2">We sent a 6-digit OTP to:</p>
                <p class="fw-bold text-primary" id="userEmailDisplay"></p>
                <p class="small text-muted">Enter the OTP below to complete registration</p>
            </div>

            <form id="otpForm" method="POST">
                @csrf
                <input type="hidden" id="verifyEmail" name="email">
                
                <div class="mb-3">
                    <label for="otp" class="form-label">OTP Code</label>
                    <input id="otp" type="text" name="otp" class="form-control otp-input" placeholder="000000" maxlength="6" required>
                </div>

                <div class="mb-3 text-center">
                    <p class="mb-1">Didn't receive the code? 
                        <span class="resend-otp" onclick="resendOTP()">Resend OTP</span>
                    </p>
                    <p class="small countdown" id="countdown">02:00</p>
                </div>

                <!-- OTP Verification Messages -->
                <div id="otpMessages"></div>

                <button type="submit" class="btn btn-success w-100 mt-2 py-2" id="verifyBtn">
                    <span class="spinner-border spinner-border-sm me-2 d-none" id="verifySpinner"></span>
                    Verify & Complete Registration
                </button>
            </form>

            <button type="button" class="btn btn-outline-success w-100 mt-2 py-2" onclick="backToRegistration()">
                ← Back to Registration
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let countdownInterval;
    let timeLeft = 120; // 2 minutes in seconds

    // Format time as MM:SS
    function formatTime(seconds) {
        const minutes = Math.floor(seconds / 60);
        const remainingSeconds = seconds % 60;
        return `${minutes.toString().padStart(2, '0')}:${remainingSeconds.toString().padStart(2, '0')}`;
    }

    // Start countdown timer
    function startCountdown() {
        const countdownElement = document.getElementById('countdown');
        countdownElement.textContent = formatTime(timeLeft);
        
        countdownInterval = setInterval(() => {
            timeLeft--;
            countdownElement.textContent = formatTime(timeLeft);
            
            if (timeLeft <= 0) {
                clearInterval(countdownInterval);
                countdownElement.textContent = 'OTP expired';
                countdownElement.className = 'small text-danger';
            }
        }, 1000);
    }

    // Reset countdown timer
    function resetCountdown() {
        clearInterval(countdownInterval);
        timeLeft = 120;
        const countdownElement = document.getElementById('countdown');
        countdownElement.textContent = formatTime(timeLeft);
        countdownElement.className = 'small countdown';
    }

    // Show message in alert box
    function showMessage(elementId, message, type) {
        const element = document.getElementById(elementId);
        element.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
    }

    // Clear messages
    function clearMessage(elementId) {
        document.getElementById(elementId).innerHTML = '';
    }

    // Registration form submission
    document.getElementById('registrationForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const registerBtn = document.getElementById('registerBtn');
        const spinner = document.getElementById('registerSpinner');
        
        // Show loading state
        registerBtn.disabled = true;
        spinner.classList.remove('d-none');
        clearMessage('registrationMessages');

        const formData = new FormData(this);
        
        console.log('=== REGISTRATION STARTED ===');
        console.log('Email:', document.getElementById('email').value);
        
        try {
            const response = await fetch('/register', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            });
            
            console.log('Response status:', response.status);
            
            const data = await response.json();
            console.log('Response data:', data);
            
            if (response.ok && data.success) {
                console.log('✅ Registration successful');
                
                // Show OTP section
                document.getElementById('registrationSection').style.display = 'none';
                document.getElementById('otpSection').style.display = 'block';
                document.getElementById('step1').classList.remove('active');
                document.getElementById('step2').classList.add('active');
                
                // Set email for verification
                document.getElementById('userEmailDisplay').textContent = data.email;
                document.getElementById('verifyEmail').value = data.email;
                
                // Start countdown timer
                startCountdown();
                
                showMessage('registrationMessages', data.message, 'success');
            
            } else {
                console.log('❌ Registration failed');
                const errorMsg = data.errors ? Object.values(data.errors).join('<br>') : (data.error || 'Registration failed');
                showMessage('registrationMessages', errorMsg, 'danger');
            }
        } catch (error) {
            console.error('Registration Error:', error);
            showMessage('registrationMessages', 'Network error: ' + error.message, 'danger');
        } finally {
            // Reset loading state
            registerBtn.disabled = false;
            spinner.classList.add('d-none');
        }
    });

    // OTP form submission 
    document.getElementById('otpForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const verifyBtn = document.getElementById('verifyBtn');
        const spinner = document.getElementById('verifySpinner');
        
        // Show loading state
        verifyBtn.disabled = true;
        spinner.classList.remove('d-none');
        clearMessage('otpMessages');

        const email = document.getElementById('verifyEmail').value;
        const otp = document.getElementById('otp').value;
        
        console.log('=== OTP VERIFICATION STARTED ===');
        console.log('Email:', email);
        console.log('OTP:', otp);
        
        try {
            const response = await fetch('/verify-otp', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    email: email,
                    otp: otp
                })
            });
            
            console.log('Response status:', response.status);
            console.log('Response OK:', response.ok);
            
            const data = await response.json();
            console.log('Full response data:', data);
            
            if (response.ok && data.success) {
                console.log('✅ OTP verification SUCCESS');
                showMessage('otpMessages', data.message, 'success');
                
                // Clear countdown
                clearInterval(countdownInterval);
                
                // Auto-redirect to login page with success message
                setTimeout(() => {
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    } else {
                        window.location.href = '/login?verified=1&message=' + encodeURIComponent('OTP Success verification! Your account has been verified. Please login to continue.');
                    }
                }, 2000);
            } else {
                console.log('❌ OTP verification FAILED');
                showMessage('otpMessages', data.error || data.message || 'OTP verification failed', 'danger');
                verifyBtn.disabled = false;
                spinner.classList.add('d-none');
            }
        } catch (error) {
            console.error('OTP Verification Error:', error);
            showMessage('otpMessages', 'Error: ' + error.message, 'danger');
            verifyBtn.disabled = false;
            spinner.classList.add('d-none');
        }
    });

    // Resend OTP function
    async function resendOTP() {
        const email = document.getElementById('verifyEmail').value;
        
        console.log('Resending OTP for:', email);
        clearMessage('otpMessages');
        
        try {
            const response = await fetch('/resend-otp', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email: email })
            });
            
            const data = await response.json();
            console.log('Resend OTP response:', data);
            
            if (response.ok && data.success) {
                showMessage('otpMessages', data.message, 'success');
                // Reset countdown timer
                resetCountdown();
                startCountdown();
            } else {
                showMessage('otpMessages', data.error || 'Failed to resend OTP', 'danger');
            }
        } catch (error) {
            console.error('Resend OTP Error:', error);
            showMessage('otpMessages', 'Network error. Please try again.', 'danger');
        }
    }

    // Back to registration form
    function backToRegistration() {
        document.getElementById('registrationSection').style.display = 'block';
        document.getElementById('otpSection').style.display = 'none';
        document.getElementById('step1').classList.add('active');
        document.getElementById('step2').classList.remove('active');
        clearInterval(countdownInterval);
        clearMessage('registrationMessages');
        clearMessage('otpMessages');
    }

    // Auto-advance OTP input
    document.getElementById('otp').addEventListener('input', function(e) {
        if (this.value.length === 6) {
            document.getElementById('verifyBtn').focus();
        }
    });

    // Clear messages when typing
    document.getElementById('email').addEventListener('input', function() {
        clearMessage('registrationMessages');
    });

    document.getElementById('otp').addEventListener('input', function() {
        clearMessage('otpMessages');
    });
</script>
</body>
</html>