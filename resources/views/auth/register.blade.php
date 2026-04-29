@extends('layouts.auth')
@section('title', 'Create Account')
@section('content')
<h2 class="auth-title">Create your account</h2>
<p class="auth-sub">Join thousands of certified HTML developers</p>

@if($errors->any())
    <div class="alert-error" style="background:rgba(239,68,68,0.1);border:0.5px solid rgba(239,68,68,0.3);border-radius:10px;padding:12px 14px;font-size:13px;color:#fca5a5;margin-bottom:16px;">
        {{ $errors->first() }}
    </div>
@endif

<div class="otp-note">
    <span>✉</span>
    <span>A 6-digit OTP will be sent to your Gmail to verify your account.</span>
</div>

<form method="POST" action="{{ route('register.otp') }}">
    @csrf
    <div class="form-row">
        <div class="form-group">
            <label class="form-label">First name</label>
            <input class="form-input" name="first_name" value="{{ old('first_name') }}" placeholder="Juan" required>
        </div>
        <div class="form-group">
            <label class="form-label">Last name</label>
            <input class="form-input" name="last_name" value="{{ old('last_name') }}" placeholder="dela Cruz" required>
        </div>
    </div>
    <div class="form-group">
        <label class="form-label">Email address (Gmail preferred)</label>
        <input class="form-input" type="email" name="email" value="{{ old('email') }}" placeholder="you@gmail.com" required>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label class="form-label">Birthday</label>
            <input class="form-input" type="date" name="birthday" value="{{ old('birthday') }}" required>
        </div>
        <div class="form-group">
            <label class="form-label">Contact number</label>
            <input class="form-input" name="contact_number" value="{{ old('contact_number') }}" placeholder="+63 9XX XXX XXXX" required>
        </div>
    </div>
    <div class="form-group">
        <label class="form-label">Affiliation type</label>
        <select class="form-select" name="affiliation_type" required>
            <option value="">Select type...</option>
            <option value="School" {{ old('affiliation_type') === 'School' ? 'selected' : '' }}>School / University</option>
            <option value="Company" {{ old('affiliation_type') === 'Company' ? 'selected' : '' }}>Company / Organization</option>
            <option value="Independent" {{ old('affiliation_type') === 'Independent' ? 'selected' : '' }}>Independent</option>
        </select>
    </div>
    <div class="form-group">
        <label class="form-label">School / Company name</label>
        <input class="form-input" name="affiliation_name" value="{{ old('affiliation_name') }}" placeholder="e.g. University of the Philippines" required>
    </div>
    <div class="form-group">
        <label class="form-label">Password</label>
        <input class="form-input" type="password" name="password" placeholder="Minimum 8 characters" required>
    </div>
    <div class="form-group">
        <label class="form-label">Confirm password</label>
        <input class="form-input" type="password" name="password_confirmation" placeholder="Repeat your password" required>
    </div>
    <button type="submit" class="btn-full">Send OTP to Gmail →</button>
</form>

<div class="auth-switch">
    Already have an account? <a href="{{ route('login') }}">Sign in</a>
</div>
@endsection
