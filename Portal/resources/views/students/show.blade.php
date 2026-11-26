@extends('layouts.app')

@section('content')

    <h1>{{ $student->name }}</h1>

    <p>Número: {{ $student->number }}</p>
    <p>Email: {{ $student->email }}</p>
    <p>Curso: {{ $student->program->name }}</p>

    <a href="{{ route('students.index') }}">Voltar</a>

@endsection