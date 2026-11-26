@extends('layouts.app')

@section('content')
    <h1>Editar Estudante</h1>

    <form method="POST" action="{{ route('students.update', $student->id) }}">
        @csrf
        @method('PUT')

        <label>Nome:</label>
        <input type="text" name="name" value="{{ $student->name }}" required>

        <label>Número:</label>
        <input type="number" name="number" value="{{ $student->number }}" required>

        <label>Email:</label>
        <input type="email" name="email" value="{{ $student->email }}" required>

        <label>Curso:</label>
        <select name="program_id" required>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}"
                    {{ $student->program_id == $program->id ? 'selected' : '' }}>
                    {{ $program->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Guardar alterações</button>
    </form>

    <a href="{{ route('students.index') }}">Voltar</a>
@endsection