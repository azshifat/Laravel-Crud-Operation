<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentData;


class StudentController extends Controller
{
    public function student()
    {
        // $studentdata = StudentData::latest()->paginate(5);
        return view('welcome');
    }

    public function about(){
        return view('about');
    }
};
