@extends('layout.main')
@section('content')

<div class="main-scrollable-content">
    <div class="compact-form-container py-5 animate-reveal">
        <div class="card border-0 shadow-lg p-4" style="max-width: 480px; margin: 0 auto; border-radius: 20px;">
            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark">New Employee</h4>
                <p class="text-muted small">Enter organizational profile details</p>
            </div>

            <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
                @csrf 
                <div class="text-center mb-4">
                    <label for="photo" class="position-relative d-inline-block">
                        <img src="{{ asset('img/default-photo.png') }}" id="preview" class="rounded-circle border border-4 border-white shadow-sm" style="width: 100px; height: 100px; object-fit: cover; cursor: pointer;">
                        <div class="position-absolute bottom-0 end-0 rounded-circle p-1 text-white" style="background: #4f46e5; width: 30px; height: 30px;"><i class="bi bi-camera-fill small"></i></div>
                    </label>
                    <input type="file" name="photo" id="photo" class="d-none" onchange="loadFile(event)">
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-bold text-secondary">FULL NAME</label>
                        <input type="text" name="employee_name" class="form-control" placeholder="John Doe" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">DEPARTMENT</label>
                        <select name="department_id" class="form-select" required>
                            @foreach($departments as $d) <option value="{{ $d->id }}">{{ $d->name }}</option> @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">POSITION</label>
                        <select name="position_id" class="form-select" required>
                            @foreach($positions as $p) <option value="{{ $p->id }}">{{ $p->name }}</option> @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">HIRE DATE</label>
                        <input type="date" name="hire_date" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">STATUS</label>
                        <select name="employment_status_id" class="form-select" required>
                            @foreach($employment_statuses as $s) <option value="{{ $s->id }}">{{ $s->name }}</option> @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-4 d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2" style="background: #4f46e5; border:none; border-radius: 10px;">Save Record</button>
                    <a href="/employees" class="btn btn-link text-muted text-decoration-none small">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .main-scrollable-content { flex-grow: 1; overflow-y: auto; height: 100%; }
</style>

<script>
    var loadFile = function(event) {
        var output = document.getElementById('preview');
        output.src = URL.createObjectURL(event.target.files[0]);
    };
</script>
@endsection