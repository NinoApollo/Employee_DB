@extends('layout.main')
@section('content')
@include('components.nav')

<div class="main-scrollable-content">
    <div class="container py-4 py-md-5 animate-fade-up">
        <div class="text-center mb-5">
            <div class="mb-4 position-relative">
                <div class="hero-icon-wrapper d-inline-block p-5 rounded-4 bg-primary-gradient shadow-lg mb-4 position-relative animate-float">
                    <svg xmlns="http://www.w3.org/2000/svg" width="72" height="72" fill="currentColor" class="bi bi-people-fill text-white" viewBox="0 0 16 16">
                        <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM5 9c-4 0-5 3-5 4s1 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816ZM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
                    </svg>
                </div>
                <h1 class="display-5 fw-bold mb-3">
                    <span class="text-gradient-primary" style="background: linear-gradient(135deg, #4f46e5, #3730a3); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Employee</span> 
                    <span class="text-dark">Management</span>
                </h1>
                <p class="lead text-secondary mb-4 mx-auto" style="max-width: 600px; font-size: 1rem;">
                    A modern platform designed to streamline HR operations and enhance team collaboration.
                </p>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="glass-card p-4 rounded-4 text-center">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 d-inline-block mb-3">
                        <i class="bi bi-people text-primary fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-2">{{ $totalEmployees ?? 0 }}</h3>
                    <p class="text-muted small mb-0 text-uppercase tracking-wider">Total Employees</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card p-4 rounded-4 text-center">
                    <div class="bg-success bg-opacity-10 p-3 rounded-3 d-inline-block mb-3">
                        <i class="bi bi-building text-success fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-2">{{ $totalDepartments ?? 0 }}</h3>
                    <p class="text-muted small mb-0 text-uppercase tracking-wider">Departments</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card p-4 rounded-4 text-center">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-3 d-inline-block mb-3">
                        <i class="bi bi-briefcase text-warning fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-2">{{ $totalPositions ?? 0 }}</h3>
                    <p class="text-muted small mb-0 text-uppercase tracking-wider">Positions</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card p-4 rounded-4 text-center">
                    <div class="bg-info bg-opacity-10 p-3 rounded-3 d-inline-block mb-3">
                        <i class="bi bi-calendar-event text-info fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-2">{{ now()->format('D') }}</h3>
                    <p class="text-muted small mb-0 text-uppercase tracking-wider">{{ now()->format('M d, Y') }}</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-8">
                <div class="glass-card p-4 rounded-4 h-100">
                    <h5 class="fw-bold mb-4">Operational Tools</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('employees.create') }}" class="text-decoration-none">
                                <div class="d-flex align-items-center p-3 bg-white border rounded-3 btn-hover-3d">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3"><i class="bi bi-person-plus text-primary"></i></div>
                                    <div>
                                        <h6 class="fw-bold mb-1 text-dark">Add Employee</h6>
                                        <p class="text-muted small mb-0">Register team member</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('employees.index') }}" class="text-decoration-none">
                                <div class="d-flex align-items-center p-3 bg-white border rounded-3 btn-hover-3d">
                                    <div class="bg-info bg-opacity-10 p-2 rounded-3 me-3"><i class="bi bi-person-lines-fill text-info"></i></div>
                                    <div>
                                        <h6 class="fw-bold mb-1 text-dark">Directory</h6>
                                        <p class="text-muted small mb-0">View & manage list</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4 rounded-4 h-100">
                    <h5 class="fw-bold mb-4">Recent Updates</h5>
                    <div class="activity-item d-flex mb-3">
                        <div class="activity-icon bg-primary bg-opacity-10 p-2 rounded-3 me-3"><i class="bi bi-clock text-primary small"></i></div>
                        <div>
                            <p class="mb-0 small text-dark"><strong>System Online</strong></p>
                            <p class="text-muted small mb-0">All modules active</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .main-scrollable-content { flex-grow: 1; overflow-y: auto; height: 100%; }
    .glass-card { background: white; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    .btn-hover-3d:hover { transform: translateY(-2px); border-color: #4f46e5; }
    .bg-primary-gradient { background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); }
</style>
@endsection