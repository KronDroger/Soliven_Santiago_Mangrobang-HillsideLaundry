<?php

namespace App\Http\Controllers\Admin;

use App\Models\LoginAttempt;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LoginLogsController extends Controller
{
    public function index()
    {
        $loginAttempts = LoginAttempt::with('user')
            ->latest('created_at')
            ->paginate(50);

        return view('admin.login-logs.index', [
            'loginAttempts' => $loginAttempts
        ]);
    }
}
