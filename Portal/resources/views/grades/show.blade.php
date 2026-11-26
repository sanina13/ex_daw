@extends('layouts.app')

@section('content')
    <h1>{{ $grade->student->name }}</h1>

    <p>Nota: {{ $grade->grade }}</p>
    <p>Unidade Curricular: {{ $grade->course->name }}</p>
    <p>Curso: {{ $grade->course->program->name }}</p>

    <a href="{{ route('grades.index') }}">Voltar</a>
@endsection
