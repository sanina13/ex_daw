@extends('layouts.app')

@section('content')
    <h1>Nova UC</h1>

    <form method="POST" action="{{ route('courses.update', $course->id) }}">
        @csrf
        @method('PUT')
        <input type="text" name="name" placeholder="Nome da UC" value="{{ $course->name }}">
        <select name="program_id">
            @foreach ($programs as $program)
                <option value="{{ $program->id }}" {{ $course->program_id == $program->id ? 'selected' : '' }}>
                    {{ $program->name }}
                </option>
            @endforeach
        </select>
        <button type="submit">Gravar</button>
    </form>
@endsection