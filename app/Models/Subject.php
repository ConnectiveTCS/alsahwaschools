<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    /** @use HasFactory<\Database\Factories\SubjectFactory> */
    use HasFactory;
    protected $fillable = [
        'name',
        'code',
        'description',
    ];
    public function studentSubjects()
    {
        return $this->hasMany(StudentSubject::class);
    }
    public function teacherSubjects()
    {
        return $this->hasMany(TeacherSubject::class);
    }
}
