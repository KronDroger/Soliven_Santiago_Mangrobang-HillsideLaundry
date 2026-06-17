@extends('layouts.app')

@section('title', 'Login Logs')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Login Activity Logs</h2>

    @if($loginAttempts->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>IP Address</th>
                        <th>Status</th>
                        <th>Login Time</th>
                        <th>Logout Time</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($loginAttempts as $log)
                        <tr>
                            <td>{{ $log->user?->name ?? 'N/A' }}</td>
                            <td>{{ $log->email }}</td>
                            <td><code>{{ $log->ip_address }}</code></td>
                            <td>
                                @if($log->successful)
                                    <span class="badge bg-success">Success</span>
                                @else
                                    <span class="badge bg-danger">Failed</span>
                                @endif
                            </td>
                            <td>{{ $log->created_at->format('M d, Y H:i:s') }}</td>
                            <td>
                                @if($log->logout_at)
                                    {{ $log->logout_at->format('M d, Y H:i:s') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center">
            {{ $loginAttempts->links() }}
        </div>
    @else
        <div class="alert alert-info">No login attempts found.</div>
    @endif
</div>
@endsection
