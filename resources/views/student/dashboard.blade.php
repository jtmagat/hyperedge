@extends('layouts.student')
@section('title', 'Dashboard')
@section('content')

<div style="margin-bottom:28px;">
    <h1 style="font-family:'Syne',sans-serif;font-size:24px;font-weight:800;margin-bottom:4px;">
        Welcome back, {{ $user->first_name }}! 👋
    </h1>
    <p style="color:var(--muted);font-size:14px;">Continue your HTML certification journey.</p>
</div>

{{-- Voucher notice --}}
@if(!$hasVoucher)
<div style="background:rgba(245,158,11,0.08);border:0.5px solid rgba(245,158,11,0.25);border-radius:12px;padding:16px 20px;margin-bottom:24px;display:flex;align-items:center;gap:12px;">
    <span style="font-size:20px;">🎟</span>
    <div>
        <div style="font-size:14px;font-weight:600;color:#fcd34d;margin-bottom:2px;">Voucher Required to Start</div>
        <div style="font-size:13px;color:rgba(255,255,255,0.5);">Contact your teacher or admin to get your exam access voucher after payment.</div>
    </div>
</div>
@endif

{{-- Certificate --}}
@if($certificate)
<div style="background:rgba(34,197,94,0.08);border:0.5px solid rgba(34,197,94,0.25);border-radius:12px;padding:16px 20px;margin-bottom:24px;display:flex;align-items:center;gap:12px;">
    <span style="font-size:24px;">🎓</span>
    <div>
        <div style="font-size:14px;font-weight:600;color:#86efac;margin-bottom:2px;">Congratulations! Certificate Issued</div>
        <div style="font-size:13px;color:rgba(255,255,255,0.5);">Code: <strong style="color:#86efac;">{{ $certificate->certificate_code }}</strong> — Sent to your email!</div>
    </div>
</div>
@endif

{{-- Stats row --}}
<div class="grid-4" style="margin-bottom:28px;">
    @php
        $completed = $modules->filter(fn($m) => $m->progress && $m->progress->is_completed)->count();
        $total = $modules->count();
        $pct = $total > 0 ? round(($completed / $total) * 100) : 0;
    @endphp
    <div class="card card-sm">
        <div class="stat-num">{{ $completed }}</div>
        <div class="stat-label">Modules Completed</div>
    </div>
    <div class="card card-sm">
        <div class="stat-num">{{ $total }}</div>
        <div class="stat-label">Total Modules</div>
    </div>
    <div class="card card-sm">
        <div class="stat-num">{{ $pct }}%</div>
        <div class="stat-label">Progress</div>
    </div>
    <div class="card card-sm">
        <div class="stat-num" style="color:{{ $certificate ? '#86efac' : 'var(--muted)' }};">
            {{ $certificate ? '✓' : '—' }}
        </div>
        <div class="stat-label">Certificate</div>
    </div>
</div>

{{-- Progress bar --}}
<div style="margin-bottom:28px;">
    <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:13px;color:var(--muted);">
        <span>Overall Progress</span><span>{{ $pct }}%</span>
    </div>
    <div style="background:rgba(255,255,255,0.06);border-radius:4px;height:6px;overflow:hidden;">
        <div style="background:var(--blue-glow);height:100%;width:{{ $pct }}%;border-radius:4px;transition:width 0.5s;"></div>
    </div>
</div>

{{-- Modules list --}}
<div class="section-title" style="font-family:'Syne',sans-serif;font-size:16px;font-weight:700;margin-bottom:14px;">Your Modules</div>

@forelse($modules as $module)
@php
    $p = $module->progress;
    $isUnlocked = $p && $p->is_unlocked;
    $isCompleted = $p && $p->is_completed;
    $cardClass = $isCompleted ? 'completed' : ($isUnlocked ? 'unlocked' : 'locked');
@endphp
<div class="module-card {{ $cardClass }}">
    <div class="module-num">{{ $module->order }}</div>
    <div class="module-info">
        <div class="module-title">{{ $module->title }}</div>
        <div class="module-meta">{{ $module->description ?? 'Module ' . $module->order }}</div>
    </div>
    @if($isCompleted)
        <span class="module-badge badge-completed">✓ Completed</span>
    @elseif($isUnlocked && $hasVoucher)
        <a href="{{ route('student.module.show', $module->id) }}" class="btn btn-primary btn-sm">Open →</a>
    @elseif($isUnlocked && !$hasVoucher)
        <span class="module-badge badge-unlocked">Needs Voucher</span>
    @else
        <span class="module-badge badge-locked">🔒 Locked</span>
    @endif
</div>
@empty
<div class="card" style="text-align:center;color:var(--muted);padding:40px;">
    No modules available yet. Check back soon!
</div>
@endforelse

@endsection
