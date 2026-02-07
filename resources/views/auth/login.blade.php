@extends('layout.main')
@section('content')
@include('components.alert')

<style>
    :root {
        --primary-indigo: #4f46e5;
        --dark-slate: #0f172a;
        --glass-bg: rgba(255, 255, 255, 0.95);
    }

    .auth-page {
        min-height: 100vh;
        background-color: #f1f5f9;
        background-image: 
            radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.15) 0px, transparent 50%),
            radial-gradient(at 100% 100%, rgba(99, 102, 241, 0.15) 0px, transparent 50%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
    }

    .auth-container {
        display: flex;
        width: 100%;
        max-width: 900px;
        background: var(--glass-bg);
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
    }

    .auth-sidebar {
        flex: 1;
        background: var(--dark-slate);
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        position: relative;
    }

    .auth-content { flex: 1.2; padding: 3.5rem; background: white; }

    .form-label {
        font-weight: 700; font-size: 0.7rem;
        text-transform: uppercase; letter-spacing: 0.08em;
        color: #64748b; margin-bottom: 0.6rem;
    }

    .input-group-custom { position: relative; margin-bottom: 1.5rem; }

    .form-control {
        padding: 0.85rem 3rem 0.85rem 2.8rem;
        border-radius: 14px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
    }

    .form-control:focus {
        border-color: var(--primary-indigo);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }

    .input-icon { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8; }

    .password-toggle {
        position: absolute; right: 1rem; top: 50%; transform: translateY(-50%);
        background: none; border: none; color: #94a3b8; cursor: pointer;
    }

    .btn-login {
        background: var(--primary-indigo);
        color: white;
        font-weight: 700;
        padding: 1rem;
        border-radius: 14px;
        border: none;
        width: 100%;
        transition: all 0.2s;
    }

    .btn-login:hover { transform: translateY(-1px); background: #4338ca; }
</style>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-sidebar">
            <div class="bg-primary p-3 rounded-4 mb-4 shadow-lg" style="background: var(--primary-indigo) !important;">
                <i class="bi bi-shield-lock text-white fs-1"></i>
            </div>
            <h2 class="fw-bold mb-2">EIS Portal</h2>
            <p class="text-white-50 text-center px-4 small">Authentication Required</p>
        </div>

        <div class="auth-content">
            <div class="mb-4">
                <h3 class="fw-bold text-dark mb-1">Sign In</h3>
                <p class="text-muted small">Please enter your credentials to continue</p>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label">Email Address</label>
                    <div class="input-group-custom">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" name="email" class="form-control" placeholder="Enter email address" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group-custom">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Enter password" required>
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login shadow-sm">Login</button>
            </form>
        </div>
    </div>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const passwordInput = document.querySelector('#passwordInput');
    const toggleIcon = document.querySelector('#toggleIcon');

    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        toggleIcon.classList.toggle('bi-eye');
        toggleIcon.classList.toggle('bi-eye-slash');
    });

    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(successAlert);
                bsAlert.close();
            }, 4000);
        }
    });
</script>

@endsection