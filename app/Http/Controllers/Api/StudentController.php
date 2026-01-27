<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\student;

class StudentController extends Controller
{   
  // Get
    public function index()
    {   
        $students = student::all()->map(function ($item){
          return [
            'id' => $item->id,
            'name' => $item->name,
            'course' => $item->course,
            'email' => $item->email,
            'phone' => $item->phone
            ];
        });
        if($students->count() > 0) 
        {
         return response()->json([
            'status' => 200,
            'students' => $students
         ],200);
        } 
        else 
        {
          return response()->json([
            'status' => 'No record found',
            'students' => $students
         ],404);
        }
    } 
   // Post
    public function store(Request $request)
    {
      $validator = $request->validate([
        'name' => 'required | string | max:191',
        'course' => 'required | string | max:191',
        'email' => 'required | email | max:191',
        'phone' => 'required | digits:10',
      ]);


       $students = student::create([
        'name' => $request->name,
        'course' => $request->course,
        'email' => $request->email,
        'phone' => $request->phone,
       ]);

      if($students)
      {
        return response()->json([
          'status'=>200,
          'message'=>"student created successfully",
        ],200);
      } 
      else 
      {
        return response()->json([
          'status'=>500,
          'message'=>"something went wrong",
        ],500);
      }
    } 
    // Get Indivisual data by id
    public function show($id)
    {
      $students = student::find($id);

      if(!$students) {
         return response()->json([
        'status' => 404,
        'message' => "No such student found",
      ],404);
      }
     
      return response()->json([
        'status' => 200,
        'student' => $students,
      ],200);    
    } 

    // Edit data 
    public function edit($id)
    {
      $students = student::find($id);
      if($students)
      {
        return response()->json([
        'status' => 200,
        'student' => $students,
        ],200);
      } 
      else 
      {
         return response()->json([
        'status' => 404,
        'message' => "No such student found",
      ],404);
      }
    } 
    // update data 
    public function update(Request $request,int $id)
    {
     $validator = $request->validate([
        'name' => 'required | string | max:191',
        'course' => 'required | string | max:191',
        'email' => 'required | email | max:191',
        'phone' => 'required | digits:10',
      ]);
      
      $students = student::find($id);

      if($students)
      {  
        $students->update([
        'name' => $request->name,
        'course' => $request->course,
        'email' => $request->email,
        'phone' => $request->phone,
        ]);

        return response()->json([
          'status'=>200,
          'message'=>"student updated successfully",
        ],200);
      } 
      else 
      {
        return response()->json([
          'status' => 404,
          'message' => "No such students found",
        ],404);
      }
    } 
    // delete 
    public function destroy($id)
    {
     $student = student::find($id);
     if($student) 
     {
       $student->delete();
       return response()->json([
        'status' => 200,
        'message' => "student deleted successfully",
       ],200);
     } 
     else 
     {
      return response()->json([
        'status' => 404,
        'message' => "No such students found",
      ],404); 
     }
    }
}
