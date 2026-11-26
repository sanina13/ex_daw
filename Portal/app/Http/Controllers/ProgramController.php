<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;

class ProgramController extends Controller
{

     /**  Display a listing of the resource.
     **/
    public function index()
    {
        return view('programs.index', ['programs' => Program::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('programs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->only(['name', 'acronym']);
        $program = Program::create($data);
        
        return redirect()->route('programs.show', $program->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {   
        $program = Program::findOrFail($id);

        return view('programs.show', ['program' => $program]);     
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $program = Program::findOrFail($id);
        

        return view('programs.edit', ['program' => $program]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $program = Program::findOrFail($id);

        $program->update($request->only(['name', 'acronym']));

        return redirect()->route('programs.show', $program->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $program = Program::findOrFail($id);

         $program->delete();

         return redirect()->route('programs.index');
    }

    
}
