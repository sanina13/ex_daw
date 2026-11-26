@extends('layouts.app')

@section('content')
    <h1>Novo Aluno</h1>

    <form method="POST" action="{{ route('students.store') }}">
        @csrf
        <label>Nome:</label>
        <input type="text" name="name" required>

        <label>Número:</label>
        <input type="number" name="number" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Curso:</label>
        <select name="program_id" required>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}">
                    {{ $program->name }}
                </option>
            @endforeach
        </select>
        <button type="submit">Gravar</button>
    </form>
@endsection