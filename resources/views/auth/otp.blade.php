@extends('layouts.auth')
@section('title', 'Verify Email')
@section('content')
<h2 class="auth-title">Check your email</h2>
<p class="auth-sub" style="margin-bottom:8px;">We sent a 6-digit OTP to</p>
<p style="text-align:center;color:#4d9fff;font-weight:600;font-size:15px;margin-bottom:24px;">
    {{ session('register_data.email') ?? session('email') ?? 'your email' }}
</p>

@if($errors->any())
    <div style="background:rgba(239,68,68,0.1);border:0.5px solid rgba(239,68,68,0.3);border-radius:10px;padding:12px 14px;font-size:13px;color:#fca5a5;margin-bottom:16px;">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('otp.verify') }}">
    @csrf
    <div class="form-group">
        <label class="form-label" style="text-align:center;display:block;">Enter OTP Code</label>
        <input class="otp-input" type="text" name="otp_code" maxlength="6" placeholder="000000" autofocus autocomplete="off" required>
    </div>
    <button type="submit" class="btn-full" style="margin-top:16px;">Verify & Create Account</button>
</form>

<div class="auth-switch" style="margin-top:20px;">
    Didn't receive it? Check spam or <a href="{{ route('register') }}">go back</a>
</div>
<p style="text-align:center;font-size:12px;color:rgba(255,255,255,0.3);margin-top:8px;">OTP expires in 10 minutes</p>
@endsection
