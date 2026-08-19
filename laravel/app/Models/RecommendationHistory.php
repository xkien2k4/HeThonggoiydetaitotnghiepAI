<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecommendationHistory extends Model
{
    protected $fillable = ['student_id', 'input_data', 'result_data', 'created_at'];

    protected $casts = [
        'input_data' => 'array',
        'result_data' => 'array',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
