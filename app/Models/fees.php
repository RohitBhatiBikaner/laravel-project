<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class fees extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_course_id',
        'student_id',
        'name',
        'fees',
        'dateofsubmit'
    ];

    public function studentCourse()
    {
        return $this->belongsTo(studentcourse::class, 'student_course_id', 'id');
    }
}