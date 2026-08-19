<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'lecturer_id',
        'student_id',
        'code',
        'name',
        'description',
        'category',
        'difficulty',
        'status',
        'max_students',
        'assigned_at',
    ];

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function assignedStudent()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function projectSkills()
    {
        return $this->hasMany(ProjectSkill::class);
    }

    public function requiredSkills()
    {
        return $this->belongsToMany(Skill::class, 'project_skills')->withPivot('required_level');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'project_subjects');
    }

    public function technologies()
    {
        return $this->belongsToMany(Technology::class, 'project_technologies');
    }

    public function careerFields()
    {
        return $this->belongsToMany(CareerGoal::class, 'project_career_fields');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function currentChangeRequests()
    {
        return $this->hasMany(ProjectChangeRequest::class, 'current_project_id');
    }

    public function requestedChangeRequests()
    {
        return $this->hasMany(ProjectChangeRequest::class, 'requested_project_id');
    }

    public function isAvailable(): bool
    {
        return in_array($this->status, ['available', 'active', 'open']) && $this->student_id === null;
    }
}
