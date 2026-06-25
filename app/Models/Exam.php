<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $table = 'exams';

    protected $fillable = [
        'title',
        'description',
        'duration',
        'status',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class, 'exam_id');
    }
}