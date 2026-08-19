<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecommendationFeedback extends Model
{
    use HasFactory;

    protected $table = 'recommendation_feedbacks';

    protected $fillable = [
        'student_id',
        'recommendation_history_id',
        'rating',
        'comment',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function history()
    {
        return $this->belongsTo(RecommendationHistory::class, 'recommendation_history_id');
    }
}
