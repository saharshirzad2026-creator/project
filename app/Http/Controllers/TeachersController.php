<?php

namespace App\Http\Controllers;
use App\Models\Image;
use App\Models\User;
use App\Models\Teachers;
use Illuminate\Http\Request;

class TeachersController extends Controller
{
    //
    // public function index(){
    //     $teachers = Teachers::with('students', 'classes')->where('user_id', '<', 77)->get();
    //     return $teachers;
    // }
    public function index(){
        return view('Teacher.allTeachers');
    }
    public function showAddForm(){
        $users = User::all();
        return view('Teacher.add', compact('users'));
    }
    public function create(Request $request){
        $teacher = new Teachers();
        $request->validate([
            "name"=>"required|min:3|max:20",
            "phoneNumber"=>"required|min:10|max:10",
            "image"=>"nullable|image|mimes:png, jpg, gif, gpeg"
        ]);
        $path = null;
        if($request->hasFile("image")){
            $path = $request->file("image")->store("images", "public");
        }
        $teacher->name = $request->name;
        $teacher->phoneNumber = $request->phoneNumber;
        $teacher->user_id = $request->user_id;
        $teacher->save();

        $image = new Image();
        $image->path = $path;
        $image->imageable_id = $teacher->id;
        $image->imageable_type = Teachers::class;
        $image->save();
        return redirect('/');
    }
}
