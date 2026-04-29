@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

<div class="grid-4 mb-6">
    <div class="card">
        <div class="stat-num">{{ $totalStudents }}</div>
        <div class="stat-label">Total Students</div>
    </div>
    <div class="card">
        <div class="stat-num">{{ $totalTeachers }}</div>
        <div class="stat-label">Teachers</div>
    </div>
    <div class="card">
        <div class="stat-num" style="color:{{ $pendingVouchers > 0 ? '#fcd34d' : 'var(--blue-accent)' }};">{{ $pendingVouchers }}</div>
        <div class="stat-label">Pending Approvals</div>
    </div>
    <div class="card">
        <div class="stat-num" style="color:#86efac;">{{ $totalCerts }}</div>
        <div class="stat-label">Certificates Issued</div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <div class="section-title">Recent Students</div>
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Joined</th></tr></thead>
            <tbody>
                @forelse($recentStudents as $student)
                <tr>
                    <td>{{ $student->full_name }}</td>
                    <td style="color:var(--muted);">{{ $student->email }}</td>
                    <td style="color:var(--muted);">{{ $student->created_at->format('M j') }}</td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:24px;">No students yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="section-title mb-4">Quick Actions</div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary">+ Add Teacher Account</a>
            <a href="{{ route('admin.vouchers.index') }}" class="btn btn-ghost">🎟 Manage Vouchers</a>
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-ghost">👤 Manage Teachers</a>
        </div>
    </div>
</div>

@endsection
