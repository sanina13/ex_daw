@extends('layouts.app')

@section('content')
    <h1>{{$course->name}}</h1>
    <p>{{$course->program->name}}</p>

    <a href="{{ route('courses.index') }}">Voltar à lista</a>
@endsection