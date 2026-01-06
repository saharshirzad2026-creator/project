<?php

namespace App\Models;

use App\Models\Image;
use App\Models\Students;
use App\Models\Classes;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teachers extends Model
{
    /** @use HasFactory<\Database\Factories\TeachersFactory> */
    use HasFactory;
    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function classes(){
        return $this->hasMany(Classes::class, 'teacher_id');
    }
    public function students(){
        return $this->hasManyThrough(Students::class, Classes::class, 'teacher_id', 'class_id');
    }
    public function images(){
        return $this->morphMany(Image::class, 'imageable');
    }
}
