@extends('layout.main')
@section('content')

<div class="main-scrollable-content">
    <div class="compact-form-container py-5 animate-reveal">
        <div class="card border-0 shadow-lg p-4" style="max-width: 480px; margin: 0 auto; border-radius: 20px;">
            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark">Edit Profile</h4>
                <p class="text-muted small">Update info for <strong>{{ $employee->employee_name }}</strong></p>
            </div>

            <form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="text-center mb-4">
                    <label for="photo" class="position-relative d-inline-block">
                        <img src="{{ $employee->photo ? asset('storage/employees/' . $employee->photo) : asset('img/default-photo.png') }}" id="profilePreview" class="rounded-circle border border-4 border-white shadow-sm" style="width: 100px; height: 100px; object-fit: cover; cursor: pointer;">
                        <div class="position-absolute bottom-0 end-0 rounded-circle p-1 text-white" style="background: #4f46e5; width: 30px; height: 30px;"><i class="bi bi-camera-fill small"></i></div>
                    </label>
                    <input type="file" name="photo" id="photo" class="d-none" onchange="previewImage(event)">
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-bold text-secondary">FULL NAME</label>
                        <input type="text" name="employee_name" class="form-control" value="{{ $employee->employee_name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">DEPARTMENT</label>
                        <select name="department_id" class="form-select">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ $employee->department_id == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">POSITION</label>
                        <select name="position_id" class="form-select">
                            @foreach($positions as $pos)
                                <option value="{{ $pos->id }}" {{ $employee->position_id == $pos->id ? 'selected' : '' }}>{{ $pos->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">HIRE DATE</label>
                        <input type="date" name="hire_date" class="form-control" value="{{ $employee->hire_date }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">STATUS</label>
                        <select name="employment_status_id" class="form-select">
                            @foreach($employment_statuses as $status)
                                <option value="{{ $status->id }}" {{ $employee->employment_status_id == $status->id ? 'selected' : '' }}>{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-4 d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2" style="background: #4f46e5; border:none; border-radius: 10px;">Update Profile</button>
                    <a href="{{ route('employees.index') }}" class="btn btn-link text-muted text-decoration-none small">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .main-scrollable-content { flex-grow: 1; overflow-y: auto; height: 100%; }
</style>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = () => document.getElementById('profilePreview').src = reader.result;
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection