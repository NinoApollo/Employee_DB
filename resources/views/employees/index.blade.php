@extends('layout.main')
@section('content')
@include('components.nav')
@include('components.alert')

<style>
    /* 1. Fix the container to fill the remaining screen height */
    .page-wrapper { 
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        padding: 1.5rem 0;
        overflow: hidden; /* Ensure no page scroll */
    }

    /* 2. Make the card a flex container */
    .data-table-card { 
        background: white; 
        border-radius: 12px; 
        border: 1px solid #e5e7eb; 
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        overflow: hidden; 
        margin-bottom: 1rem;
    }
    
    /* 3. Make the table area scrollable */
    .table-responsive-scroll {
        flex-grow: 1;
        overflow-y: auto;
        position: relative;
    }

    /* 4. Sticky Header */
    .table-head th { 
        position: sticky;
        top: 0;
        z-index: 10;
        background: #fcfdfe; 
        color: #64748b; 
        font-size: 0.75rem; 
        text-transform: uppercase; 
        letter-spacing: 0.05em; 
        padding: 1rem; 
        border-bottom: 2px solid #eef2ff;
        box-shadow: inset 0 -1px 0 #eef2ff;
    }

    /* Table Styling */
    .avatar-circle { width: 38px; height: 38px; border-radius: 8px; object-fit: cover; background: #f1f5f9; }
    .status-badge { padding: 0.35rem 0.7rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600; }
    .status-active { background: #eef2ff; color: #4338ca; border: 1px solid #e0e7ff; }
    .status-dept { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }

    .action-btn { 
        width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; 
        border-radius: 6px; border: 1px solid #e2e8f0; color: #64748b; background: white; transition: all 0.2s; 
    }
    .action-btn:hover { background: #f5f7ff; color: #4f46e5; border-color: #4f46e5; transform: translateY(-1px); }

    /* Fixed Pagination Footer */
    .pagination-footer {
        background: white;
        padding: 1rem 1.5rem;
        border-top: 1px solid #e5e7eb;
        flex-shrink: 0;
    }
</style>

<div class="page-wrapper">
    <div class="container-fluid px-lg-5 d-flex flex-column h-100">
        <div class="flex-shrink-0 d-flex justify-content-between align-items-end mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">Organization Directory</h4>
                <p class="text-muted small mb-0">Displaying {{ $employees->count() }} records</p>
            </div>
        </div>

        <div class="data-table-card shadow-sm">
            <div class="table-responsive-scroll">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-head">
                        <tr>
                            <th class="ps-4">Employee</th>
                            <th>Role</th>
                            <th>Department</th>
                            <th>Hire Date</th>
                            <th>Status</th>
                            <th class="pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $employee->photo ? asset('storage/employees/' . $employee->photo) : asset('img/default-photo.png') }}" 
                                         class="avatar-circle border employee-photo" onerror="this.src='{{ asset('img/default-photo.png') }}'">
                                    <div>
                                        <div class="fw-bold text-dark mb-0">{{ $employee->employee_name }}</div>
                                        <div class="text-muted small">#{{ str_pad($employee->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-secondary fw-medium">{{ $employee->position->name }}</td>
                            <td><span class="status-badge status-dept">{{ $employee->department->name ?? 'N/A' }}</span></td>
                            <td class="text-muted small">{{ \Carbon\Carbon::parse($employee->hire_date)->format('M d, Y') }}</td>
                            <td><span class="status-badge status-active">{{ $employee->employment_status->name ?? 'Active' }}</span></td>
                            <td class="pe-4 text-end">
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('employees.show', $employee) }}" class="action-btn" title="View"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('employees.edit', $employee) }}" class="action-btn" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <button class="action-btn text-danger" data-bs-toggle="modal" data-bs-target="#del{{ $employee->id }}"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">No staff found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($employees->hasPages())
                <div class="pagination-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted">Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} of {{ $employees->total() }}</span>
                        {{ $employees->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@foreach($employees as $employee)
<div class="modal fade" id="del{{ $employee->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-body p-4 text-center">
                <i class="bi bi-exclamation-circle text-danger fs-1 mb-3"></i>
                <h6 class="fw-bold">Remove Employee?</h6>
                <p class="small text-muted mb-4">You are removing <b>{{ $employee->employee_name }}</b>. This action is permanent.</p>
                <div class="d-grid gap-2">
                    <form action="{{ route('employees.destroy', $employee) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger w-100">Delete Record</button>
                    </form>
                    <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function() {
    @if(session('success'))
        const successMsg = '{{ session('success') }}'.toLowerCase();
        if (successMsg.includes('deleted')) {
            setTimeout(() => { window.location.reload(); }, 1500);
        }
    @endif
    
    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('error', function() {
            this.src = '{{ asset("img/default-photo.png") }}';
        });
    });
});
</script>
@endsection