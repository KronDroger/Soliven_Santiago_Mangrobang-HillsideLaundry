@extends('layouts.app')

@section('content')
<div class="container-fluid">
    @php
        $decryptName = function ($user) {
            if (!$user) {
                return '-';
            }

            $name = $user->getRawOriginal('name');

            try {
                return \Illuminate\Support\Facades\Crypt::decryptString($name);
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return $name;
            }
        };
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Staff Management</h1>
            <p class="text-muted small mb-0">Approve, activate, and deactivate accounts before they can access the system.</p>
        </div>
        <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-outline-primary btn-sm px-3">
            <i class="bi bi-journal-text me-2"></i>Audit Logs
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-uppercase text-muted small fw-bold mb-2">Total Accounts</div>
                    <div class="h2 mb-0">{{ $summary['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-uppercase text-muted small fw-bold mb-2">Pending Approval</div>
                    <div class="h2 mb-0 text-warning">{{ $summary['pending'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-uppercase text-muted small fw-bold mb-2">Active</div>
                    <div class="h2 mb-0 text-success">{{ $summary['active'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-uppercase text-muted small fw-bold mb-2">Inactive</div>
                    <div class="h2 mb-0 text-danger">{{ $summary['inactive'] }}</div>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Approval</th>
                            <th>Status</th>
                            <th>Lock Status</th>
                            <th>Joined</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $decryptName($user) }}</div>
                                    <div class="text-muted small">ID {{ $user->id }}</div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-{{ $user->role === 'superadmin' ? 'dark' : ($user->role === 'admin' ? 'primary' : 'secondary') }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $user->approval_status === 'approved' ? 'success' : ($user->approval_status === 'pending' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($user->approval_status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }}">
                                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    @if ($user->isLocked())
                                        <span class="badge bg-danger">
                                            <i class="bi bi-lock-fill me-1"></i>Locked
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="bi bi-unlock-fill me-1"></i>Unlocked
                                        </span>
                                    @endif
                                </td>
                                <td>{{ optional($user->created_at)->format('M d, Y') }}</td>
                                <td class="text-end">
                                    @if (auth()->user()->isSuperAdmin() && $user->id !== auth()->user()->id)
                                        <button type="button" class="btn btn-info btn-sm me-2 change-role-trigger" data-user-id="{{ $user->id }}" data-user-name="{{ $decryptName($user) }}" data-user-role="{{ $user->role }}" title="Change user role">
                                            <i class="bi bi-person-check me-1"></i>Role
                                        </button>
                                    @endif
                                    @if ($user->role === 'superadmin')
                                        <span class="text-muted small">Protected</span>
                                    @elseif ($user->isLocked())
                                        <form action="{{ route('admin.staff.unlock', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm" title="Clear failed login attempts">
                                                <i class="bi bi-unlock me-1"></i>Unlock
                                            </button>
                                        </form>
                                    @elseif ($user->approval_status === 'pending')
                                        <form action="{{ route('admin.staff.approve', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                        </form>
                                    @elseif ($user->is_active)
                                        @if ($user->isAdmin() && !auth()->user()->isSuperAdmin())
                                            <span class="text-muted small">Protected</span>
                                        @else
                                            <button type="button" class="btn btn-outline-danger btn-sm deactivate-trigger" data-user-id="{{ $user->id }}" data-user-name="{{ $decryptName($user) }}" title="Deactivate account">
                                                Deactivate
                                            </button>
                                        @endif
                                    @else
                                        <form action="{{ route('admin.staff.activate', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm">Activate</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
    </div>
</div>


            <!-- Deactivate Modal -->
            <div class="modal fade" id="deactivateModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Deactivate Account</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Are you sure you want to deactivate <strong id="deactivateUserName"></strong>?</p>
                            <p class="text-muted small mb-3">This will block the account from logging in.</p>
                            <label class="form-label">Reason (Optional)</label>
                            <textarea id="deactivationReason" class="form-control" rows="3" placeholder="Enter reason for deactivation..."></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" id="submitDeactivate" class="btn btn-danger">Deactivate</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Change Role Modal -->
            <div class="modal fade" id="changeRoleModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Change User Role</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Change role for: <strong id="userNameDisplay"></strong></p>
                            <label class="form-label">Select Role</label>
                            <select id="roleSelect" class="form-select" required>
                                <option value="staff">Staff</option>
                                <option value="admin">Admin</option>
                                <option value="superadmin">Superadmin</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" id="submitChangeRole" class="btn btn-info">Change Role</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                {{ $users->links() }}
            </div>
        </div>
<script>
// Store modal instances and current user data
let deactivateModal, changeRoleModal;
let currentDeactivateUserId = null;
let currentChangeRoleUserId = null;

document.addEventListener('DOMContentLoaded', function() {
    // Initialize modals
    const deactivateModalElement = document.getElementById('deactivateModal');
    const changeRoleModalElement = document.getElementById('changeRoleModal');
    
    if (deactivateModalElement) {
    deactivateModal = bootstrap.Modal.getOrCreateInstance(deactivateModalElement);
    }

    if (changeRoleModalElement) {
        changeRoleModal = bootstrap.Modal.getOrCreateInstance(changeRoleModalElement);
    }
    
    // Setup deactivate modal triggers
    document.querySelectorAll('.deactivate-trigger').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            currentDeactivateUserId = this.getAttribute('data-user-id');
            const userName = this.getAttribute('data-user-name');
            
            document.getElementById('deactivateUserName').textContent = userName;
            document.getElementById('deactivationReason').value = '';
            
            if (deactivateModal) {
                deactivateModal.show();
            }
        });
    });
    
    // Setup change role modal triggers
    document.querySelectorAll('.change-role-trigger').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            currentChangeRoleUserId = this.getAttribute('data-user-id');
            const userName = this.getAttribute('data-user-name');
            const userRole = this.getAttribute('data-user-role');
            
            document.getElementById('userNameDisplay').textContent = userName;
            document.getElementById('roleSelect').value = userRole;
            
            if (changeRoleModal) {
                changeRoleModal.show();
            }
        });
    });
    
    // Submit deactivation
    const submitDeactivate = document.getElementById('submitDeactivate');
    if (submitDeactivate) {
        submitDeactivate.addEventListener('click', function() {
            const reason = document.getElementById('deactivationReason').value;
            
            if (!currentDeactivateUserId) {
                console.error('No user selected for deactivation');
                return;
            }
            
            // Show loading state
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Processing...';
            
            fetch(`/admin/staff/${currentDeactivateUserId}/deactivate`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ deactivation_reason: reason })
            })
            .then(async response => {
                const contentType = response.headers.get('content-type') || '';
                const data = contentType.includes('application/json') ? await response.json() : {};

                if (!response.ok) {
                    throw new Error(data.message || 'Failed to deactivate user');
                }

                return data;
            })
            .then(data => {
                if (data.success !== false) {
                    if (deactivateModal) {
                        deactivateModal.hide();
                    }
                    location.reload();
                } else {
                    alert(data.message || 'Failed to deactivate user');
                    this.disabled = false;
                    this.innerHTML = 'Deactivate';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert(error.message || 'An error occurred while deactivating the user');
                this.disabled = false;
                this.innerHTML = 'Deactivate';
            });
        });
    }
    
    // Submit role change
    const submitChangeRole = document.getElementById('submitChangeRole');
    if (submitChangeRole) {
        submitChangeRole.addEventListener('click', function() {
            const role = document.getElementById('roleSelect').value;
            
            if (!currentChangeRoleUserId) {
                console.error('No user selected for role change');
                return;
            }
            
            // Show loading state
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Processing...';
            
            fetch(`/admin/staff/${currentChangeRoleUserId}/change-role`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ role: role })
            })
            .then(async response => {
                const contentType = response.headers.get('content-type') || '';
                const data = contentType.includes('application/json') ? await response.json() : {};

                if (!response.ok) {
                    throw new Error(data.message || 'Failed to change user role');
                }

                return data;
            })
            .then(data => {
                if (data.success !== false) {
                    if (changeRoleModal) {
                        changeRoleModal.hide();
                    }
                    location.reload();
                } else {
                    alert(data.message || 'Failed to change user role');
                    this.disabled = false;
                    this.innerHTML = 'Change Role';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert(error.message || 'An error occurred while changing the user role');
                this.disabled = false;
                this.innerHTML = 'Change Role';
            });
        });
    }
});
</script>
@endsection