<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password - Laundry Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #64748b;
            --success: #10b981;
            --danger: #ef4444;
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

        .link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .link:hover {
            color: #1d4ed8;
        }

        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }

        #messageContainer {
            display: none;
        }

        .success-state {
            text-align: center;
        }

        .success-icon {
            font-size: 3rem;
            color: var(--success);
            margin-bottom: 1rem;
        }

        * {
            transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        }
    </style>
</head>
<body>

<div class="card shadow-lg" style="width: 420px;">
    <div class="card-header">
        <img src="https://cdn-icons-png.flaticon.com/512/859/859271.png" alt="Laundry Shop" class="logo">
        <h4 class="mb-2 fw-bold">Forgot Password?</h4>
        <p class="mb-0 opacity-90">We'll help you recover your account</p>
    </div>
    <div class="card-body">

        <!-- Form Section -->
        <div id="formSection">
            <p class="text-secondary small mb-4">
                Enter your email address and we'll send you a link to reset your password.
            </p>

            <form id="forgotPasswordForm">
                @csrf
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input id="email" type="email" name="email" class="form-control with-icon" 
                               placeholder="Enter your email" required autofocus>
                    </div>
                </div>

                <!-- Messages -->
                <div id="messageContainer"></div>

                <button type="submit" class="btn btn-primary w-100 py-3" id="submitBtn">
                    <span class="spinner-border spinner-border-sm me-2 d-none" id="submitSpinner"></span>
                    Send Reset Link
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <p class="mb-0 small text-secondary">Remember your password? 
                    <a href="{{ route('login') }}" class="link">Back to login</a>
                </p>
            </div>
        </div>

        <!-- Success Section -->
        <div id="successSection" style="display: none;" class="success-state">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h5 class="fw-bold mb-2">Check Your Email</h5>
            <p class="text-secondary mb-4">
                We've sent a password reset link to your email address. Please check your inbox and follow the link to reset your password.
            </p>
            <p class="text-secondary small mb-4">
                The link will expire in 60 minutes for security reasons.
            </p>
            <a href="{{ route('login') }}" class="btn btn-primary w-100 py-3">
                <i class="fas fa-arrow-left me-2"></i>Back to Login
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
               '{{ csrf_token() }}';
    }

    function showMessage(message, type) {
        const container = document.getElementById('messageContainer');
        const icon = type === 'success' ? 'fa-check-circle' : 
                     type === 'warning' ? 'fa-exclamation-triangle' : 'fa-exclamation-circle';
        
        container.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show">
            <i class="fas ${icon} me-2"></i> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;
        
        container.style.display = 'block';
        
        if (type === 'success') {
            setTimeout(() => {
                const alert = container.querySelector('.alert');
                if (alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        }
    }

    document.getElementById('forgotPasswordForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submitBtn');
        const spinner = document.getElementById('submitSpinner');
        const email = document.getElementById('email').value;
        
        submitBtn.disabled = true;
        spinner.classList.remove('d-none');

        try {
            const response = await fetch('/forgot-password', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    email: email
                })
            });
            
            const data = await response.json();
            
            if (response.ok || response.status === 200) {
                // Show success state
                document.getElementById('formSection').style.display = 'none';
                document.getElementById('successSection').style.display = 'block';
            } else {
                const errorMsg = data.errors ? Object.values(data.errors).flat().join('<br>') : 
                               data.error || data.message || 'Failed to send reset link.';
                showMessage(errorMsg, 'danger');
            }
        } catch (error) {
            showMessage('Network error. Please check your connection and try again.', 'danger');
        } finally {
            submitBtn.disabled = false;
            spinner.classList.add('d-none');
        }
    });

    document.getElementById('email').addEventListener('input', function() {
        document.getElementById('messageContainer').innerHTML = '';
    });

    document.addEventListener('DOMContentLoaded', function() {
        console.log('🔧 Forgot Password page loaded');
    });
</script>
</body>
</html>
