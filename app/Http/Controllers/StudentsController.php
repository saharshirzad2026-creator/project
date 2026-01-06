<?php

namespace App\Http\Controllers;

use App\Models\Students;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    //
    // public function index(){
    //     $students = Students::with('teacher', 'subject')->get();
    //     return  $students;
    // }
    public function index(){
        $students = Students::where('id', '>', 77)->orWhere('user_id', '>', 77)->get();
        return $students;
    }
}
