<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\SendRegistrationOTP;
use App\Notifications\SendLoginOTP;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Step 1: Register and Send OTP
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                function ($attribute, $value, $fail) {
                    $existingVerifiedUser = User::where('email', $value)
                        ->where('is_verified', true)
                        ->exists();
                    
                    if ($existingVerifiedUser) {
                        $fail('The email has already been taken.');
                    }
                },
            ],
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Check if user exists but is not verified
            $existingUnverifiedUser = User::where('email', $request->email)
                ->where('is_verified', false)
                ->first();

            if ($existingUnverifiedUser) {
                // Update existing unverified user instead of creating new one
                $user = $existingUnverifiedUser;
                $user->update([
                    'name' => $request->name,
                    'password' => Hash::make($request->password),
                ]);
            } else {
                // Create new user
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'is_verified' => false,
                ]);
            }

            // Generate OTP using User model method
            $otp = $user->generateOtp();

            // Send OTP via email
            $user->notify(new SendRegistrationOTP($otp, $user->name));

            return response()->json([
                'success' => true,
                'message' => 'Registration successful! Please check your email for OTP verification.',
                'user_id' => $user->id,
                'email' => $user->email,
                'debug_otp' => $otp // Remove this in production
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Registration error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Registration failed. Please try again.'
            ], 500);
        }
    }

    // Step 2: Verify OTP and Complete Registration - FIXED VERSION
    public function verifyOTP(Request $request)
    {
        \Log::info('=== OTP VERIFICATION STARTED ===');
        \Log::info('Request data:', $request->all());

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|digits:6'
        ]);

        if ($validator->fails()) {
            \Log::error('Validation failed:', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::where('email', $request->email)->first();
            
            if (!$user) {
                \Log::error('User not found for email: ' . $request->email);
                return response()->json([
                    'success' => false,
                    'error' => 'User not found.'
                ], 404);
            }

            \Log::info('User found:', [
                'id' => $user->id,
                'email' => $user->email,
                'is_verified' => $user->is_verified,
                'stored_otp' => $user->otp,
                'otp_expires_at' => $user->otp_expires_at,
                'current_time' => now(),
            ]);

            // Check if user is already verified
            if ($user->isVerified()) {
                \Log::info('User already verified');
                return response()->json([
                    'success' => false,
                    'error' => 'Email is already verified.'
                ], 400);
            }

            // Manual OTP verification
            if (!$user->otp) {
                \Log::error('No OTP found for user');
                return response()->json([
                    'success' => false,
                    'error' => 'No OTP found. Please request a new one.'
                ], 400);
            }

            if (!$user->otp_expires_at) {
                \Log::error('No OTP expiration time found');
                return response()->json([
                    'success' => false,
                    'error' => 'OTP expiration time not set.'
                ], 400);
            }

            if (now()->gt($user->otp_expires_at)) {
                \Log::error('OTP expired', [
                    'expires_at' => $user->otp_expires_at,
                    'current_time' => now()
                ]);
                return response()->json([
                    'success' => false,
                    'error' => 'OTP has expired. Please request a new one.'
                ], 400);
            }

            // Compare OTPs
            $storedOtp = (string) $user->otp;
            $inputOtp = (string) $request->otp;
            
            \Log::info('OTP Comparison:', [
                'stored_otp' => $storedOtp,
                'input_otp' => $inputOtp,
                'match' => $storedOtp === $inputOtp,
            ]);

            if ($storedOtp !== $inputOtp) {
                \Log::error('OTP mismatch');
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid OTP code.'
                ], 400);
            }

            // SUCCESS: Mark as verified and clear OTP
            \Log::info('OTP verification SUCCESS - marking user as verified');
            
            $user->update([
                'is_verified' => true,
                'email_verified_at' => now(),
                'otp' => null,
                'otp_expires_at' => null
            ]);

            \Log::info('User verified successfully');

            return response()->json([
                'success' => true,
                'message' => 'OTP Success verification! Your email has been verified successfully.',
                'redirect_url' => '/login?verified=1&message=' . urlencode('OTP Success verification! Your account has been verified. Please login to continue.')
            ]);

        } catch (\Exception $e) {
            \Log::error('OTP verification exception: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'error' => 'OTP verification failed. Please try again.'
            ], 500);
        }
    }

    // Resend OTP for registration
    public function resendOTP(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        // Check if user is already verified
        if ($user->isVerified()) {
            return response()->json([
                'success' => false,
                'error' => 'Email is already verified.'
            ], 400);
        }

        // Generate new OTP using User model method
        $otp = $user->generateOtp();

        // Send new OTP
        $user->notify(new SendRegistrationOTP($otp, $user->name));

        return response()->json([
            'success' => true,
            'message' => 'New OTP sent to your email!'
        ]);
    }

    // Login - Step 1: Check credentials and send OTP - UPDATED WITH ADMIN BYPASS
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Check if user exists and password is correct
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid credentials'
            ], 401);
        }

        // Check if user is verified
        if (!$user->is_verified) {
            return response()->json([
                'success' => false,
                'error' => 'Please verify your email address first. Check your inbox for verification email.'
            ], 401);
        }

        // ✅ ADMIN BYPASS: If user is admin, login directly without OTP
        if ($user->role === 'admin') {
            Auth::login($user);
            
            Log::info("Admin logged in directly: " . $user->email);

            return response()->json([
                'success' => true,
                'message' => 'Admin login successful!',
                'redirect_url' => '/dashboard',
                'is_admin' => true // Add this flag to identify admin login
            ]);
        }

        // For regular users, proceed with OTP flow
        // Generate OTP and login attempt ID using your User model methods
        $otp = $user->generateOtp();
        $loginAttemptId = $user->generateLoginAttempt();

        try {
            $user->notify(new SendLoginOTP($otp, $user->name));
            
            Log::info("Login OTP sent to: " . $request->email);

            return response()->json([
                'success' => true,
                'message' => 'OTP sent to your email. Please verify to complete login.',
                'login_attempt_id' => $loginAttemptId,
                'email' => $request->email,
                'debug_otp' => $otp
            ]);

        } catch (\Exception $e) {
            Log::error("Failed to send login OTP: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'OTP generated. Check debug info.',
                'login_attempt_id' => $loginAttemptId,
                'email' => $request->email,
                'debug_otp' => $otp,
                'email_error' => 'Email sending failed: ' . $e->getMessage()
            ]);
        }
    }

    // Login - Step 2: Verify OTP - FIXED VERSION
    public function verifyLoginOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'login_attempt_id' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => 'User not found'
            ], 400);
        }

        if (!$user->verifyLoginAttempt($request->login_attempt_id)) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid login attempt'
            ], 400);
        }

        if (!$user->hasValidOtp()) {
            return response()->json([
                'success' => false,
                'error' => 'OTP has expired'
            ], 400);
        }

        if (!$user->verifyOtp($request->otp)) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid OTP code'
            ], 400);
        }

        // Regular session login
        Auth::login($user);
        
        $user->clearLoginAttempt();
        $user->clearOtp();

        if ($request->remember_device) {
            $deviceToken = bin2hex(random_bytes(32));
            $user->setTrustedDevice($deviceToken);
        }

        Log::info("User logged in successfully: " . $user->email);

        return response()->json([
            'success' => true,
            'message' => 'Login successful!',
            'redirect_url' => '/dashboard'
        ]);
    }

    // Resend OTP for login
    public function resendLoginOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'login_attempt_id' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => 'User not found'
            ], 400);
        }

        if (!$user->verifyLoginAttempt($request->login_attempt_id)) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid login attempt'
            ], 400);
        }

        // Generate new OTP
        $newOtp = $user->generateOtp();

        try {
            $user->notify(new SendLoginOTP($newOtp, $user->name));
            
            return response()->json([
                'success' => true,
                'message' => 'New OTP sent to your email!',
                'login_attempt_id' => $request->login_attempt_id,
                'debug_otp' => $newOtp
            ]);

        } catch (\Exception $e) {
            Log::error("Resend OTP email failed: " . $e->getMessage());
            
            return response()->json([
                'success' => true,
                'message' => 'New OTP generated. Check debug info.',
                'login_attempt_id' => $request->login_attempt_id,
                'debug_otp' => $newOtp,
                'email_error' => 'Email sending failed: ' . $e->getMessage()
            ]);
        }
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Successfully logged out',
            'redirect_url' => '/login'
        ]);
    }

    // Get current user
    public function user(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                'role' => $request->user()->role,
                'verified' => $request->user()->isVerified()
            ]
        ]);
    }
}