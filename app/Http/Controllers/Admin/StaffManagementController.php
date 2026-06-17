<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class StaffManagementController extends Controller
{
    public function index()
    {
        $users = User::orderByRaw("CASE WHEN role = 'superadmin' THEN 0 WHEN role = 'admin' THEN 1 ELSE 2 END")
            ->orderByRaw("CASE WHEN approval_status = 'pending' THEN 0 WHEN is_active = 1 THEN 1 ELSE 2 END")
            ->latest()
            ->paginate(15);

        $summary = [
            'total' => User::count(),
            'pending' => User::where('approval_status', 'pending')->count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
        ];

        return view('admin.staff.index', compact('users', 'summary'));
    }

    public function auditLogs()
    {
        $logs = AuditLog::with(['actor', 'subject'])
            ->latest()
            ->paginate(25);

        return view('admin.audit-logs.index', compact('logs'));
    }

    public function approve(User $user)
    {
        $actor = auth()->user();
        abort_unless($actor && $actor->canManageUser($user), 403);

        $user->approveAccount($actor->id);

        AuditLog::record(
            'staff_account_approved',
            $actor,
            $user,
            "Approved {$user->name}'s account",
            ['role' => $user->role]
        );

        return back()->with('success', 'Account approved and activated.');
    }

    public function activate(User $user)
    {
        $actor = auth()->user();
        abort_unless($actor && $actor->canManageUser($user), 403);

        $user->activateAccount($actor->id);

        AuditLog::record(
            'staff_account_activated',
            $actor,
            $user,
            "Activated {$user->name}'s account",
            ['role' => $user->role]
        );

        return back()->with('success', 'Account activated.');
    }

    public function deactivate(Request $request, User $user)
    {
        $actor = auth()->user();
        
        // Prevent deactivating admins unless actor is superadmin
        if ($user->isAdmin() && !$actor->isSuperAdmin()) {
            abort(403, 'Only superadmins can deactivate admin accounts.');
        }

        abort_unless($actor && $actor->canManageUser($user), 403);

        $validated = $request->validate([
            'deactivation_reason' => 'nullable|string|max:1000',
        ]);

        $user->deactivateAccount($actor->id, $validated['deactivation_reason'] ?? null);

        AuditLog::record(
            'staff_account_deactivated',
            $actor,
            $user,
            "Deactivated {$user->name}'s account",
            [
                'role' => $user->role,
                'reason' => $validated['deactivation_reason'] ?? null,
            ]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Account deactivated.',
            ]);
        }

        return back()->with('success', 'Account deactivated.');
    }

    public function unlock(User $user)
    {
        $actor = auth()->user();
        abort_unless($actor && $actor->canManageUser($user), 403);

        $user->unlock();

        AuditLog::record(
            'staff_account_unlocked',
            $actor,
            $user,
            "Unlocked {$user->name}'s account (cleared failed login attempts)",
            ['role' => $user->role]
        );

        return back()->with('success', 'Account unlocked. Failed login attempts cleared.');
    }

    public function changeRole(Request $request, User $user)
    {
        $actor = auth()->user();
        
        // Only superadmins can change roles
        abort_unless($actor && $actor->isSuperAdmin(), 403, 'Only superadmins can change user roles.');
        
        // Prevent changing superadmin role
        abort_if($user->isSuperAdmin() && $user->id !== $actor->id, 403, 'Superadmin roles cannot be changed.');

        $validated = $request->validate([
            'role' => 'required|in:staff,admin,superadmin',
        ]);

        $oldRole = $user->role;
        $user->update(['role' => $validated['role']]);

        AuditLog::record(
            'staff_role_changed',
            $actor,
            $user,
            "Changed {$user->name}'s role from " . strtoupper($oldRole) . " to " . strtoupper($validated['role']),
            ['old_role' => $oldRole, 'new_role' => $validated['role']]
        );

        $message = "Role changed from " . ucfirst($oldRole) . " to " . ucfirst($validated['role']);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}