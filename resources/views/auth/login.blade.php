@extends('layout')

@section('title', 'Ingia - Uzunguni SDA Church Mbeya')

@section('content')
<style>
    .login-card {
        max-width: 420px;
        margin: 50px auto;
        background: #ffffff;
        padding: 32px 28px;
        border-radius: 10px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    }

    .login-card h2 {
        margin: 0 0 8px 0;
        color: #1e3a5f;
        text-align: center;
    }

    .login-card p.subtitle {
        margin: 0 0 24px 0;
        color: #6b7280;
        font-size: 14px;
        text-align: center;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: #374151;
        font-size: 14px;
    }

    .form-group input[type="email"],
    .form-group input[type="password"] {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 15px;
        box-sizing: border-box;
    }

    .form-group input:focus {
        outline: none;
        border-color: #1e3a5f;
    }

    .remember-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        color: #4b5563;
    }

    .btn-login {
        width: 100%;
        background: #1e3a5f;
        color: #ffffff;
        border: none;
        padding: 12px;
        border-radius: 6px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-login:hover {
        background: #162c49;
    }

    .alert-error {
        background: #fef2f2;
        border: 1px solid #ef4444;
        color: #991b1b;
        padding: 10px 12px;
        border-radius: 6px;
        margin-bottom: 16px;
        font-size: 14px;
    }

    .alert-success {
        background: #ecfdf5;
        border: 1px solid #10b981;
        color: #065f46;
        padding: 10px 12px;
        border-radius: 6px;
        margin-bottom: 16px;
        font-size: 14px;
    }
</style>

<div class="login-card">
    <h2>Ingia Kwenye Mfumo</h2>
    <p class="subtitle">Uzunguni SDA Church Mbeya</p>

    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Barua Pepe (Email)</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@uzungunisda.org">
        </div>

        <div class="form-group">
            <label for="password">Neno Siri (Password)</label>
            <input type="password" id="password" name="password" required placeholder="••••••••">
        </div>

        <label class="remember-row">
            <input type="checkbox" name="remember">
            <span>Nikumbuke kwenye kifaa hiki</span>
        </label>

        <button type="submit" class="btn-login">Ingia</button>
    </form>
</div>
@endsection
