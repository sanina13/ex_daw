<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('program')->get();

        return response()->json($students, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string",
            "number" => "required|string|unique:students,number",
            "email" => "required|email|unique:students,email",
            "program_id" => "required|integer|exists:programs,id"
        ]);

        $student = Student::create($validated);

        return response()->json($student->load('program'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::with('program')->find($id);

        if(!$student){
            return response()->json([
                'message' => 'Aluno não encontrado'
            ], 404);
        }

        return response()->json($student, 200);   
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $student = Student::with("program")->find($id);

        if(!$student){
            return response()->json([
                'message' => 'Aluno não encontrado'
            ], 404);
        }

        $validated = $request->validate([
            "name" => "required|string",
            "number" => ["required", "string", Rule::unique('students', 'number')->ignore($student->id)],
            "email" => ["required", "email" ,Rule::unique('students', 'email')->ignore($student->id)],
            "program_id" => "required|integer|exists:programs,id"
        ]);

        $student->update($validated);

        return response()->json($student->load('program'), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $student = Student::find($id);

        if(!$student){
            return response()->json([
                'message' => 'Aluno não encontrado'
            ], 404);
        }

        $student->delete();

        return response()->noContent();
    }
}
