@extends('layouts.app')

@section('content')
<div class="container-fluid">
    @php
        $decryptName = function ($user) {
            if (!$user) {
                return null;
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
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Audit Logs</h1>
            <p class="text-muted small mb-0">Review staff approval, activation, and deactivation activity.</p>
        </div>
        <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-primary btn-sm px-3">
            <i class="bi bi-people me-2"></i>Staff List
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Action</th>
                            <th>Actor</th>
                            <th>Target</th>
                            <th>Description</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td>{{ optional($log->created_at)->format('M d, Y h:i A') }}</td>
                                <td><span class="badge bg-primary">{{ $log->action }}</span></td>
                                <td>{{ $decryptName($log->actor) ?? 'System' }}</td>
                                <td>{{ $decryptName($log->subject) ?? '-' }}</td>
                                <td>{{ $log->description }}</td>
                                <td>{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No audit logs available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection