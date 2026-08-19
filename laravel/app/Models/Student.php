<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'student_code',
        'major',
        'gpa',
        'preferred_difficulty',
        'career_goal_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function careerGoal()
    {
        return $this->belongsTo(CareerGoal::class);
    }

    public function studentSubjects()
    {
        return $this->hasMany(StudentSubject::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'student_subjects')->withPivot('score');
    }

    public function studentSkills()
    {
        return $this->hasMany(StudentSkill::class);
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'student_skills')->withPivot('level');
    }

    public function interests()
    {
        return $this->belongsToMany(Interest::class, 'student_interests');
    }

    public function technologies()
    {
        return $this->belongsToMany(Technology::class, 'student_technologies');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoriteProjects()
    {
        return $this->belongsToMany(Project::class, 'favorites');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function recommendationHistories()
    {
        return $this->hasMany(RecommendationHistory::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(RecommendationFeedback::class);
    }

    public function changeRequests()
    {
        return $this->hasMany(ProjectChangeRequest::class);
    }

    public function getProfileCompletionAttribute(): int
    {
        $score = 0;
        if (!empty($this->user->name) && !empty($this->student_code) && !empty($this->major)) $score += 15;
        if ($this->gpa > 0) $score += 15;
        if ($this->subjects()->count() > 0) $score += 15;
        if ($this->skills()->count() > 0) $score += 15;
        if ($this->interests()->count() > 0) $score += 10;
        if ($this->technologies()->count() > 0) $score += 10;
        if ($this->career_goal_id) $score += 10;
        if (!empty($this->preferred_difficulty)) $score += 10;
        return min(100, $score);
    }
}
