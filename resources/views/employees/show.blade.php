@extends('layout.main')
@section('content')

<div class="main-scrollable-content">
    <div class="compact-form-container py-5 animate-reveal">
        <div class="card overflow-hidden shadow-lg border-0 mx-auto" style="max-width: 420px; border-radius: 20px;">
            <div class="text-center py-5" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);">
                <img src="{{ $employee->photo ? asset('storage/employees/' . $employee->photo) : asset('img/default-photo.png') }}" 
                     class="rounded-circle border border-4 border-white shadow mb-3" 
                     style="width: 110px; height: 110px; object-fit: cover;">
                <h4 class="text-white fw-bold mb-0">{{ $employee->employee_name }}</h4>
                <span class="badge bg-white text-primary rounded-pill px-3 py-1 mt-2" style="color: #4f46e5 !important; font-size: 0.75rem;">{{ $employee->position->name }}</span>
            </div>

            <div class="card-body p-4 bg-white text-center">
                <div class="row g-3">
                    <div class="col-6 text-start">
                        <p class="text-muted small fw-bold text-uppercase mb-1">Department</p>
                        <p class="fw-medium mb-0 small">{{ $employee->department->name }}</p>
                    </div>
                    <div class="col-6 text-end">
                        <p class="text-muted small fw-bold text-uppercase mb-1">Status</p>
                        <p class="fw-medium mb-0 small" style="color: #4f46e5;">{{ $employee->employment_status->name }}</p>
                    </div>
                    <div class="col-12"><hr class="my-2 opacity-10"></div>
                    <div class="col-6 text-start">
                        <p class="text-muted small fw-bold text-uppercase mb-1">Joined Date</p>
                        <p class="fw-medium mb-0 small text-dark">{{ \Carbon\Carbon::parse($employee->hire_date)->format('M d, Y') }}</p>
                    </div>
                    <div class="col-6 text-end">
                        <p class="text-muted small fw-bold text-uppercase mb-1">ID Ref</p>
                        <p class="fw-medium mb-0 small text-dark">#{{ str_pad($employee->id, 4, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary flex-grow-1" style="background: #4f46e5; border:none; border-radius: 10px;">Edit Profile</a>
                    <a href="/employees" class="btn btn-light px-3 border" style="border-radius: 10px;">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .main-scrollable-content { flex-grow: 1; overflow-y: auto; height: 100%; }
</style>
@endsection