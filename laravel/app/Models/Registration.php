<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'student_id',
        'project_id',
        'status',
        'note',
        'rejection_reason',
        'registered_at',
        'reviewed_at',
        'applied_at',
        'approved_at',
        'rejected_at',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
