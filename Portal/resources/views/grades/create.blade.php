
@extends('layouts.app')

@section('content')
    <h1>Adicionar Nota</h1>

    <form method="POST" action="{{ route('grades.store') }}">
        @csrf

        <label>Estudante:</label>
        <select name="student_id" required>
            @foreach ($students as $student)
                <option value="{{ $student->id }}">
                    {{ $student->name }}
                </option>
            @endforeach
        </select>

        <label>Unidade Curricular:</label>
        <select name="course_id" required>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}">
                    {{ $course->name }}
                </option>
            @endforeach
        </select>

        <label>Nota:</label>
        <input type="number" name="grade" min="0" max="20" required>

        <button type="submit">Guardar</button>
    </form>

    <a href="{{ route('grades.index') }}">Voltar</a>
@endsection
