<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectChangeRequest extends Model
{
    protected $fillable = [
        'student_id',
        'current_project_id',
        'requested_project_id',
        'reason',
        'status',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function currentProject()
    {
        return $this->belongsTo(Project::class, 'current_project_id');
    }

    public function requestedProject()
    {
        return $this->belongsTo(Project::class, 'requested_project_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
