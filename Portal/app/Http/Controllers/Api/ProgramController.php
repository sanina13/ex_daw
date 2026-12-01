<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Program;

class ProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $programs = Program::all();

        return response()->json($programs, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'acronym' => 'required|string',
        ]);

        $program = Program::create($validated);

        return response()->json($program, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $program = Program::find($id);

        if(!$program){
            return response()->json([
                'message' => 'Programa não encontrado'
            ], 404);
        }

        return response()->json($program, 200);   
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $program = Program::find($id);

        if(!$program){
            return response()->json([
                'message' => 'Programa não encontrado'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'acronym' => 'required|string',
        ]);

        $program->update($validated);

        return response()->json($program, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $program = Program::find($id);

        if(!$program){
            return response()->json([
                'message' => 'Programa não encontrado'
            ], 404);
        }

        $program->delete();

        return response()->noContent();
    }
}
