<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::with('program')->get();

        return response()->json($courses, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'program_id' => 'required|integer|exists:programs,id'
        ]);

        $course = Course::create($validated);

        return response()->json($course->load('program'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $course = Course::with('program')->find($id);

        if (!$course) {
            return response()->json([
                'message' => 'Unidade curricular não encontrada'
            ], 404);
        }

        return response()->json($course, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $course = Course::with('program')->find($id);

        if (!$course) {
            return response()->json([
                'message' => 'Unidade curricular não encontrada'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'program_id' => 'required|integer|exists:programs,id'
        ]);

        $course->update($validated);

        return response()->json($course->load('program'), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'message' => 'Unidade curricular não encontrada'
            ], 404);
        }

        $course->delete();

        return response()->noContent();
    }
}
