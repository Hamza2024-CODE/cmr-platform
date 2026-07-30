@extends('layouts.app')

@section('title', 'دخول - SAN3A')

@section('styles')
<style>
    .login-wrapper {
        max-width: 480px;
        margin: 40px auto;
    }

    .login-card-mac {
        background: var(--san3a-surface);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border: 1px solid var(--san3a-border);
        border-radius: 24px;
        padding: 36px;
        box-shadow: var(--san3a-shadow);
    }

    .login-title {
        font-size: 26px;
        font-weight: 900;
        color: var(--san3a-text);
        text-align: center;
        margin-bottom: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .field-group {
        margin-bottom: 24px;
    }

    .field-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 800;
        font-size: 14px;
        margin-bottom: 8px;
        color: var(--san3a-text);
    }

    .field-input {
        width: 100%;
        padding: 14px 18px;
        border-radius: 14px;
        border: 1px solid var(--san3a-border);
        background: var(--san3a-bg);
        color: var(--san3a-text);
        font-size: 15px;
        font-family: inherit;
        transition: all 0.25s ease;
        display: block;
    }

    .field-input:focus {
        outline: none;
        border-color: var(--san3a-sky);
        box-shadow: var(--san3a-glow);
        background: var(--san3a-surface);
    }

    .remember-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
        font-size: 14px;
    }

    .remember-label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        color: var(--san3a-text);
        font-weight: 700;
    }

    .remember-checkbox {
        width: 18px;
        height: 18px;
        border-radius: 6px;
        accent-color: var(--san3a-blue);
    }

    .login-submit-btn {
        width: 100%;
        padding: 15px;
        font-size: 16px;
        font-weight: 800;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--san3a-blue) 0%, #1e50a2 100%);
        color: white;
        border: none;
        cursor: pointer;
        box-shadow: 0 6px 20px rgba(10, 61, 145, 0.25);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .login-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: var(--san3a-glow);
    }
</style>
@endsection

@section('content')
<div class="login-wrapper">
    <div class="login-card-mac">
        <h2 class="login-title">
            <i class="fa-solid fa-right-to-bracket" style="color: var(--san3a-sky);"></i> دخول
        </h2>

        <form method="POST" action="{{ route('login.web') }}">
            @csrf

            <div class="field-group">
                <label for="email" class="field-label">
                    <i class="fa-solid fa-envelope" style="color: var(--san3a-sky);"></i> البريد الإلكتروني *
                </label>
                <input type="email" id="email" name="email" class="field-input" placeholder="admin@san3a.gov.dz" required>
                @error('email')
                    <div style="color: #dc2626; font-size: 13px; margin-top: 6px; font-weight: 700;">{{ $message }}</div>
                @enderror
            </div>

            <div class="field-group">
                <label for="password" class="field-label">
                    <i class="fa-solid fa-lock" style="color: var(--san3a-sky);"></i> كلمة المرور *
                </label>
                <input type="password" id="password" name="password" class="field-input" required>
            </div>

            <div class="remember-row">
                <label class="remember-label">
                    <input type="checkbox" name="remember" class="remember-checkbox"> تذكر بيانات الدخول
                </label>
            </div>

            <button type="submit" class="login-submit-btn">
                <i class="fa-solid fa-right-to-bracket"></i> دخول
            </button>
        </form>
    </div>
</div>
@endsection
