@extends('layouts.app')

@section('content')
    <h1>{{$program->name}}</h1>
    <p>{{$program->acronym}}</p>

    <a href="{{ route('programs.index') }}">Voltar à lista</a>
@endsection