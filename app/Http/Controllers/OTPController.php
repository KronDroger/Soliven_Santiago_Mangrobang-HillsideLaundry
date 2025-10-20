<?php

namespace App\Http\Controllers;

use App\Models\OTP;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendOTP;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class OTPController extends Controller
{
    public function generateOTP($length = 6)
    {
        return str_pad(random_int(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
    }

    // Send OTP for Registration
    public function sendRegistrationOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email'
        ]);

        try {
            // Cleanup old OTPs for this email
            OTP::where('email', $request->email)->delete();

            $otp = $this->generateOTP();
            
            OTP::create([
                'email' => $request->email,
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(10),
                'purpose' => 'registration'
            ]);

            // Send OTP via Gmail
            Mail::to($request->email)->send(new SendOTP($otp, 'registration'));

            return response()->json([
                'success' => true,
                'message' => 'OTP sent successfully to your email!'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Registration OTP Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP. Please try again.'
            ], 500);
        }
    }

    // Verify OTP and Complete Registration
    public function verifyRegistrationOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'name' => 'required|string|max:255',
            'password' => 'required|min:8|confirmed'
        ]);

        try {
            $otpRecord = OTP::where('email', $request->email)
                ->where('otp', $request->otp)
                ->where('purpose', 'registration')
                ->where('is_used', false)
                ->first();

            if ($otpRecord && $otpRecord->isValid()) {
                $otpRecord->markAsUsed();

                // Create user
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'email_verified_at' => now(), // Mark email as verified
                ]);

                // Auto login after registration
                Auth::login($user);

                return response()->json([
                    'success' => true,
                    'message' => 'Registration successful!',
                    'redirect' => '/dashboard'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP'
            ], 400);

        } catch (\Exception $e) {
            \Log::error('Registration Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Registration failed. Please try again.'
            ], 500);
        }
    }

    // Send OTP for Login
    public function sendLoginOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        try {
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email not registered.'
                ], 404);
            }

            // Cleanup old OTPs
            OTP::where('email', $request->email)->delete();

            $otp = $this->generateOTP();
            
            OTP::create([
                'email' => $request->email,
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(10),
                'purpose' => 'login'
            ]);

            // Send OTP via Gmail
            Mail::to($request->email)->send(new SendOTP($otp, 'login'));

            // Store email in session for verification
            session(['login_email' => $request->email]);

            return response()->json([
                'success' => true,
                'message' => 'OTP sent to your email!'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Login OTP Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP. Please try again.'
            ], 500);
        }
    }

    // Verify OTP for Login
    public function verifyLoginOTP(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $email = session('login_email');

        if (!$email) {
            return response()->json([
                'success' => false,
                'message' => 'Session expired. Please try logging in again.'
            ], 401);
        }

        $otpRecord = OTP::where('email', $email)
            ->where('otp', $request->otp)
            ->where('purpose', 'login')
            ->where('is_used', false)
            ->first();

        if ($otpRecord && $otpRecord->isValid()) {
            $otpRecord->markAsUsed();

            $user = User::where('email', $email)->first();
            Auth::login($user);

            // Clear session
            session()->forget('login_email');

            return response()->json([
                'success' => true,
                'message' => 'Login successful!',
                'redirect' => '/dashboard'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid or expired OTP'
        ], 400);
    }
}