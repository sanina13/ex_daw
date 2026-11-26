<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Course;

class GradeController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {       
        return view('grades.index', ['grades' => Grade::with(['student', 'course.program'])->get()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::all();
        $courses = Course::all();

        return view('grades.create', ['students' => $students, 'courses' => $courses]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->only(["student_id", "course_id", "grade"]);

        $grade = Grade::create($data);

        return redirect()->route('grades.show', $grade->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $grade = Grade::findOrFail($id);

        return response(
            "<div> 
                <h1>{$grade->student->name}</h1>
                <p>{$grade->grade}</p>
                <p>{$grade->course->name}</p>
                <p>{$grade->course->program->name}</p>
            </div>"
        );     
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $grade = Grade::findOrFail($id);


        $students = Student::all();

        $courses = Course::all();

        return view('grades.edit', [
            'grade' => $grade,
            'students' => $students,
            'courses' => $courses
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $grade = Grade::findOrFail($id);

        $grade->update($request->only(['student_id', 'course_id', 'grade']));

        return redirect()->route('grades.show', $grade->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $grade = Grade::findOrFail($id);

        $grade->delete();

        return redirect()->route('grades.index');
    }
}
