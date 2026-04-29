@extends('layouts.teacher')
@section('title', 'Dashboard')
@section('content')

<div style="margin-bottom:24px;">
    <h1 style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;margin-bottom:4px;">Welcome, {{ $teacher->first_name }}!</h1>
    <p style="color:var(--muted);font-size:13px;">Manage your modules and quizzes.</p>
</div>

<div class="grid-3 mb-6">
    <div class="card">
        <div class="stat-num">{{ $modules->count() }}</div>
        <div class="stat-label">Your Modules</div>
    </div>
    <div class="card">
        <div class="stat-num">{{ $totalQuizzes }}</div>
        <div class="stat-label">Quizzes Created</div>
    </div>
    <div class="card">
        <div class="stat-num">{{ $totalStudents }}</div>
        <div class="stat-label">Total Students</div>
    </div>
</div>

<div class="flex items-center justify-between mb-4">
    <div class="section-title">Your Modules</div>
    <a href="{{ route('teacher.modules.create') }}" class="btn btn-primary btn-sm">+ New Module</a>
</div>

@forelse($modules as $module)
<div style="background:var(--card);border:0.5px solid var(--border);border-radius:12px;padding:18px 22px;margin-bottom:10px;display:flex;align-items:center;gap:16px;">
    <div style="width:40px;height:40px;border-radius:8px;background:rgba(30,91,219,0.15);border:0.5px solid rgba(46,127,255,0.2);display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:15px;font-weight:800;color:var(--blue-accent);flex-shrink:0;">{{ $module->order }}</div>
    <div style="flex:1;">
        <div style="font-weight:600;font-size:14px;margin-bottom:3px;">{{ $module->title }}</div>
        <div style="font-size:12px;color:var(--muted);">{{ $module->lessons_count }} lessons</div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('teacher.modules.show', $module->id) }}" class="btn btn-ghost btn-sm">Manage →</a>
    </div>
</div>
@empty
<div class="card" style="text-align:center;color:var(--muted);padding:40px;">
    No modules yet. <a href="{{ route('teacher.modules.create') }}" style="color:var(--blue-accent);">Create your first module</a>
</div>
@endforelse

@endsection
