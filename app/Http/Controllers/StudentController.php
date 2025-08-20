<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function user_detail()
    {
         return Student::all();
        
    }
    public function create()
    {
        Student::create([
            'name'=>'Aabhas',
            'email'=>'aabhas@123gmail.com'
        ]);
        return 'created';
    }
    public function read(){
        return Student::all();
        return student::find(2);

    }
    // public function update()
    // {
    //     $student= Student::find(2);
    //     $student->name ='Bitc';
    //     $student->save();
    //     return 'updated';
    // }
    public function delete(){
        $student = Student::find(2);
        $student->delete();
    }
    // public function addstudent(Request $request)
    // {   
    // if($request->has("name") && $request->name != "")
    //     {
    //     return "hello ". $request->name;
    // }
    // else{ 
    //     return response("the key name is required and name should not be empty",400);
    //  }
    // }
    public function addstudent(Request $request)
    {
        $student = new students();
        $student->name=$request->name;
        $student->email=$request->email;
        if($student->save())
        {
            return "Student added";
        }
        else{
            return "operation failed";         }
    }
    function updateStudent(Request $request){
        $student = Student::find($request->id);
        $student->name=$request->name;
        $student->email=$request->email;
        if( $student->save() ){
            return["result"=> "student updated"];
        }
        else{
            return ["result"=>"student not updated"];
        }
    }
    public function store(Request $request)
    {
        \Log::info('Incoming request:', $request->all());
        \Log::info('Request name: ' . $request->input('name'));
\Log::info('Request email: ' . $request->input('email'));
\Log::info('Has photo: ' . ($request->hasFile('photo') ? 'yes' : 'no'));
        // return ["kdjf"=>"dkfjdk"];
         $validate= $request->validate([
             'name'=>'required|string|max:100',
            'email'=>'required|email|unique:students,email',
             "photo"=>"nullable|image"
            
         ]);
         if ($request->hasfile('photo'))
         {
             $validate['photo'] =$request->file('photo')->store('student_photos','public');
        }
         Student::create($validate);
         return response()->json(['message'=>'student updated succesfully']);
    }
    public function all_student(){
        return Student::all();
    }

     public function update(Request $request,$id)
     {
      $student =Student::findOrfail($id);
      $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('student_photos', 'public');
        }

        $student->update($validated);

        return response()->json(['message' => 'Student updated successfully!']);
     }

    public function destroy($id)
    {
        $student = Student::findorfail($id);
        $student->delete();
        return response()->json(['message'=>'student updated succesfully']);
    }
    public function show($id)
    {
        return Student::findOrfail($id);
    }
}

