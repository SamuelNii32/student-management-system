<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'name',
        'description',
        'professor_id',
    ];

    /**
     * One-to-One relationship with Professor (inverse)
     */
    public function professor()
    {
        return $this->belongsTo(Professor::class);
    }

    /**
     * Many-to-Many relationship with Students
     */
    public function students()
    {
        return $this->belongsToMany(Student::class, 'course_student');
    }
}
