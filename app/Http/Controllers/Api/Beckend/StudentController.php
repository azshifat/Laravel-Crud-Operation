<?php

namespace App\Http\Controllers\Api\Beckend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\StudentData;

class StudentController extends Controller
{
    public function Show(Request $req){
        $studentdata = StudentData::latest()->paginate(5);

        return response()->json([
            'status'=> true,
            'data' => $studentdata,
        ]);
    }
    

    public function Insert(Request $req){
        $req->validate(
            [
            'name'=> 'required',
            'age'=> 'required|integer',
            'address'=> 'required|unique:student_data,address',
            'major'=> 'required'
            ],
            [
                'name.required' => 'Name is a required field',
                'age.required' => 'Age is a required field',
                'age.integer' => 'Age must be a number',
                'address.required' => 'Address is a required field',
                'major.required' => 'Major is a required field'
            ]
        );

        StudentData::insert([
            'name' => $req->name,
            'age' => $req->age,
            'address' => $req->address,
            'major' => $req->major,
        ]);

        return response()->json([
            'status' => true,
            'message' => "Inserted Successfully"
        ]);
    }
    


    public function Edit(Request $req){
        $studentdata = StudentData::findOrFail($req->id);
        // StudentData::where("user_id", $req->id)->first();
        return response()->json([
            'status'=> true,
            'data' => $studentdata,
        ]);
    }
    


    public function Update(Request $req){
        $req->validate(
            [
                'name'=> 'required',
                'age'=> 'required|integer',
                'address'=> 'required',
                'major'=> 'required'
            ]
        );
        // dd($req);

        StudentData::findOrFail($req->id)->update([
            'name' => $req->name,
            'age' => $req->age,
            'address' => $req->address,
            'major' => $req->major,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Updated Successfully"
        ]);
    }



    public function Delete(Request $req){
        StudentData::findOrFail($req->id)->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Deleted Successfully"
        ]);
    }



    public function Search(Request $req) {

        return "";
    }



    public function Get(Request $req){
        return "";
    }
}
