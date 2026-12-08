<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Grade;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $grades = Grade::with(['student', 'course.program'])->get();

        return response()->json($grades, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|integer|exists:students,id',
            'course_id' => 'required|integer|exists:courses,id',
            'grade' => 'required|numeric|between:0,20'
        ]);

        $grade = Grade::create($validated);

        return response()->json(
            $grade->load(['student', 'course.program']),
            201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $grade = Grade::with(['student', 'course.program'])->find($id);

        if (!$grade) {
            return response()->json([
                'message' => 'Nota não encontrada'
            ], 404);
        }

        return response()->json($grade, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $grade = Grade::with(['student', 'course.program'])->find($id);

        if (!$grade) {
            return response()->json([
                'message' => 'Nota não encontrada'
            ], 404);
        }

        $validated = $request->validate([
            'student_id' => 'required|integer|exists:students,id',
            'course_id' => 'required|integer|exists:courses,id',
            'grade' => 'required|numeric|between:0,20'
        ]);

        $grade->update($validated);

        return response()->json(
            $grade->load(['student', 'course.program']),
            200
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $grade = Grade::find($id);

        if (!$grade) {
            return response()->json([
                'message' => 'Nota não encontrada'
            ], 404);
        }

        $grade->delete();

        return response()->noContent();
    }
}
