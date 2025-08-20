<?php

namespace App\Http\Controllers;
Use  App\Models\Teacher;
Use  App\Models\Course;
Use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class CourseTeacherController extends Controller
{
    public function create_teacher()
    {
        teacher::insert([
          ['name' => 'Alice Smith', 'email' => 'alice@example.com'],
        ['name' => 'Bob Johnson', 'email' => 'bob@example.com'],
        ['name' => 'Charlie Brown', 'email' => 'charlie@example.com'], 
        ]);
        return "Multiple teachers inserted!";
    }
    public function create_course()
    {
        for ($i = 1; $i <= 20; $i++) {
        course::create([
            'title' => 'Course ' . $i,
            'description' => 'This is the description for Course ' . $i,
            'teacher_id' => rand(1, 3),
          
        ]);}
        return "Multiple courses inserted!";
    }
    public function fetch_teachers(){
        $teachers = DB::table('teachers')->get();
        return response()->json($teachers);
    }
     public function fetch_courses(){
        $courses = DB::table('courses')->get();
        return response()->json($courses);
    }

   public function courses_with_teachers()
{
    $coursesWithTeachers = DB::table('courses')
        ->join('teachers', 'courses.teacher_id', '=', 'teachers.id')
        ->select('courses.title', 'teachers.name as teacher_name')
        ->get();

    return response()->json($coursesWithTeachers);
    // return ['id'=>'aas'];
}

public function getSubjects($id)
{
    $data = DB::table('teachers')
        ->join('courses', 'teachers.id', '=', 'courses.teacher_id')
        ->where('teachers.id', $id)
        ->select('teachers.name as teacher_name', 'courses.title as course_title')
        ->get();

    if ($data->isEmpty()) {
        return response()->json(['message' => 'Teacher not found or no courses assigned'], 404);
    }

    return response()->json($data);
}

// now we are implementing elequent model relationships
public function get_primary_course($id)
{
    $teacher = Teacher::find($id);
$primaryCourse = $teacher->primaryCourse;  // One single course
return response()->json($primaryCourse);

}
public function assignCourseToTeacher($teacherId, $courseId)
{
    $teacher = Teacher::findOrFail($teacherId);
    $teacher->courses()->attach($courseId);

    return response()->json(['message' => 'Course assigned to teacher successfully']);
}
public function getCoursesOfTeacher($teacherId)
{
    $teacher = Teacher::with('courses')->findOrFail($teacherId);

    return response()->json([
        'teacher' => $teacher->name,
        'courses' => $teacher->courses
    ]);
}

}
