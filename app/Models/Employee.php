<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
    protected $fillable = [
        'employee_name',
        'department_id',
        'position_id',
        'hire_date',
        'employment_status_id',
        'photo',
    ];

    public function position(){
        return $this->belongsTo(Position::class);
    }

    public function department(){
        return $this->belongsTo(Department::class);
    }

    public function employment_status(){
        return $this->belongsTo(EmploymentStatus::class);
    }
}
