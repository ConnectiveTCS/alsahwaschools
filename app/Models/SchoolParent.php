<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolParent extends Model
{
    /** @use HasFactory<\Database\Factories\SchoolParentFactory> */
    use HasFactory;
    protected $fillable = [
        'user_id',
        'personal_info_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function personalInfo()
    {
        return $this->belongsTo(PersonalInfo::class);
    }
    public function students()
    {
        return $this->belongsToMany(Student::class, 'parent_student', 'parent_id', 'student_id');
    }
    public function parentStudents()
    {
        return $this->hasMany(ParentStudent::class, 'parent_id');
    }
}
