
@extends('layouts.app')

@section('content')
    <h1>Editar Nota</h1>

    <form method="POST" action="{{ route('grades.update', $grade->id) }}">
        @csrf
        @method('PUT')

        <label>Estudante:</label>
        <select name="student_id" required>
            @foreach ($students as $student)
                <option value="{{ $student->id }}"
                    {{ $grade->student_id == $student->id ? 'selected' : '' }}>
                    {{ $student->name }}
                </option>
            @endforeach
        </select>

        <label>Unidade Curricular:</label>
        <select name="course_id" required>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}"
                    {{ $grade->course_id == $course->id ? 'selected' : '' }}>
                    {{ $course->name }}
                </option>
            @endforeach
        </select>

        <label>Nota:</label>
        <input type="number" name="grade"
               value="{{ $grade->grade }}"
               min="0" max="20" required>

        <button type="submit">Guardar alterações</button>
    </form>

    <a href="{{ route('grades.index') }}">Voltar</a>
@endsection
