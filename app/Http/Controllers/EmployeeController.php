<?php

namespace App\Http\Controllers;

use App\Models\EmploymentStatus;
use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $employees = Employee::with(['position', 'department', 'employment_status'])
            ->when($search, function($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('employee_name', 'like', "%{$search}%")
                    ->orWhere('hire_date', 'like', "%{$search}%")
                    ->orWhereHas('employment_status', function($statusQuery) use ($search) {
                        $statusQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('department', function($departmentQuery) use ($search) {
                        $departmentQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('position', function($positionQuery) use ($search) {
                        $positionQuery->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $employment_statuses = EmploymentStatus::all();
        $departments = Department::all();
        $positions = Position::all();
        return view('employees.create', compact('departments', 'positions', 'employment_statuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_name' => 'required|string|max:100',
            'department_id' => 'required|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'hire_date' => 'required|date',
            'employment_status_id' => 'required|exists:employment_statuses,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $filename = time(). '.' . $request->photo->extension();
            $request->photo->storeAs('employees', $filename, 'public');
            $validated['photo'] = $filename;
        }

        Employee::create($validated);
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'total_employees' => Employee::count(),
                'total_departments' => Department::count(),
                'total_positions' => Position::count()
            ]);
        }
        
        return redirect()->route('employees.index')->with('success', 'Employee added successfully');
    }

    public function show(Employee $employee)
    {
        $employment_statuses = EmploymentStatus::all();
        $departments = Department::all();
        $positions = Position::all();
        return view('employees.show', compact('employee', 'positions', 'departments', 'employment_statuses'));
    }

    public function edit(Employee $employee)
    {
        $employment_statuses = EmploymentStatus::all();
        $departments = Department::all();
        $positions = Position::all();
        return view('employees.edit', compact('employee', 'positions', 'departments', 'employment_statuses'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'employee_name' => 'required|string|max:100',
            'department_id' => 'required|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'hire_date' => 'required|date',
            'employment_status_id' => 'required|exists:employment_statuses,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($employee->photo && Storage::disk('public')->exists('employees/'.$employee->photo)) {
                Storage::disk('public')->delete('employees/'.$employee->photo);
            }

            $filename = time().'.'.$request->photo->extension();
            $request->photo->storeAs('employees', $filename, 'public');
            $validated['photo'] = $filename;
        }

        $employee->update($validated);
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'total_employees' => Employee::count(),
                'total_departments' => Department::count(),
                'total_positions' => Position::count()
            ]);
        }
        
        return redirect()->route('employees.index')->with('success', 'Employee updated successfully');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->photo && Storage::disk('public')->exists('employees/'.$employee->photo)) {
            Storage::disk('public')->delete('employees/'.$employee->photo);
        }
        $employee->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'total_employees' => Employee::count(),
                'total_departments' => Department::count(),
                'total_positions' => Position::count()
            ]);
        }
        
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully');
    }
}