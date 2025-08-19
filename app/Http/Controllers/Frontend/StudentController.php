<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function ShowStudent(Request $req){
        $name = "Student";
        $js = 'student';

        if ($req->ajax()) {
            return view('student.ajaxBlade', compact('name', 'js'));
        }
        else{
            return view('student.main', compact('name', 'js'));
        }
    }
    
    
    public function SearchStudent(Request $req){
        $name = "Student";
        $js = 'student';
        return view('student.main', compact('name', 'js'));
    }
}
