<?php

namespace App\Models;

use App\Models\Classes;
use App\Models\Teachers;
use App\Models\Subjects;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Students extends Model
{
    /** @use HasFactory<\Database\Factories\StudentsFactory> */
    use HasFactory;
    public function user(){
       return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function subject(){
        return $this->belongsToMany(Subjects::class, 'grades', 'student_id', 'subject_id')->withPivot('grade');
    }
    public function teacher(){
        return $this->hasOneThrough(Teachers::class, Classes::class, 'id', 'id', 'class_id', 'teacher_id');
    }
}
