@extends('layout.main')
@section('content')

<style>
    .exit-page {
        min-height: 100vh;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
    }

    .exit-card {
        background: white;
        border-radius: 32px;
        padding: 4rem 3rem;
        text-align: center;
        max-width: 400px;
        width: 100%;
        border: 1px solid #e2e8f0;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
    }

    .exit-icon-box {
        width: 80px; height: 80px;
        background: #fffbeb;
        color: #d97706;
        border-radius: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 2rem;
    }

    .btn-logout {
        background: #0f172a;
        color: white;
        font-weight: 700;
        padding: 0.9rem 2rem;
        border-radius: 14px;
        border: none;
        width: 100%;
        margin-bottom: 1.25rem;
        transition: all 0.2s;
    }

    .btn-logout:hover { background: #1e293b; transform: translateY(-2px); }
</style>

<div class="exit-page">
    <div class="exit-card">
        <div class="exit-icon-box">
            <i class="bi bi-door-open-fill fs-1"></i>
        </div>
        <h3 class="fw-bold text-dark mb-2">Confirm Logout</h3>
        <p class="text-muted small mb-4">Are you sure you want to end your session?</p>
        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Yes, Sign Out</button>
        </form>
        <a href="/employees" class="btn-cancel text-decoration-none small fw-bold text-secondary">No, Stay Logged In</a>
    </div>
</div>

@endsection