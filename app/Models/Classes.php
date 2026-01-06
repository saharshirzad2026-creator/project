<?php

namespace App\Models;

use App\Models\Teachers;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    /** @use HasFactory<\Database\Factories\ClassesFactory> */
    use HasFactory;
    public function teachers(){
        return $this->belongsTo(Teachers::class, 'teacher_id', 'id');
    }
}
