<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;
    protected $fillable = [
        'user_id',
        'personal_info_id',
    ];

    public function studentSubjects()
    {
        return $this->hasMany(StudentSubject::class);
    }
    public function parents()
    {
        return $this->belongsToMany(SchoolParent::class, 'parent_student', 'student_id', 'parent_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function personalInfo()
    {
        return $this->belongsTo(PersonalInfo::class);
    }
    public function parentStudents()
    {
        return $this->hasMany(ParentStudent::class, 'student_id');
    }
}
