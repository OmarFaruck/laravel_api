<?php

namespace App\Http\Controllers\Api;

use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         return response ()->Json(Student::all(),201);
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
         if ($request->hasFile('image')) {
            $imgpath=$request->file('image')->store('student','public');
         }

         $student=Student::create([

            'name'=>$request->name,
            'eamil'=>$request->eamil,
            'address'=>$request->address,
            'image'=>$request->$imgpath,    

         ]);

         return $response()->Json($student,201);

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
       $request->validate([
        'name'    => 'required|string',
        'email'   => 'required|email',
        'address' => 'required|string',
    ]);

    $student = Student::find($id);

    if (!$student) {
        return response()->Json(['message' => 'Student not found'], 404);
    }

    $imgpath = $student->image;

    if ($request->hasFile('image')) {
        $imgpath = $request->file('image')->store('student', 'public');
    }

    $student->update([
        'name'    => $request->name,
        'email'   => $request->email,
        'address' => $request->address,
        'image'   => $imgpath,
    ]);

    return response()->Json([
        'message' => 'Student Updated Successfully',
        'data'    => $student
    ], 200);
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $student=Student::FindorFail($id);
       $student->delete();
          return response()->Json([
        'message' => 'Student destroy Successfully',
        
    ], 200);

    }
}
