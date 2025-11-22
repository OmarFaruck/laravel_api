<?php

namespace App\Http\Controllers\Api;

use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MyStudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       return response()->Json(Student::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
                 $validated = $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:students',
            'address'=> 'required',
            'image'  => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        $imgpath=null();
        if($request->hasFile('image')){
             $imgpath=$request->file('image'->store('students','public'));
            }
             $student = Student::create([
                 'name'=>$request->name,
             'email'=>$request->email,
                'address'=>$request->address,
                'image'=>$request->$imgpath,
             ]);

                return response()->Json([
                'message'=>'student created sucessfully',
                'date'=>$customer,
            ],201);

        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Student::FindorFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
            $validated = $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:students',
            'address'=> 'required',
            'image'  => 'nullable|image|mimes:jpg,jpeg,png'
        ]);
        $student=Student::find($id);
        $imgpath=$student->image;
            if($request->hasFile('image')){
             $imgpath=$request->file('image'->store('students','public'));
            }
            $student->update([
                     'name'=>$request->name,
             'email'=>$request->email,
                'address'=>$request->address,
                'image'=>$request->$imgpath,

            ]);
               return response()->Json([
                'message'=>'student update sucessfully',
                'date'=>$student,
            ],201);



        }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student= Student::FindorFail($id);
        $student->delete();
         return response()->Json([
                'message'=>'student destroy sucessfully',
                'date'=>$student,
            ],200);

    }
}
