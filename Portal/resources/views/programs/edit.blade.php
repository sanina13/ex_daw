@extends('layouts.app')

@section('content')
    <h1>Alterar curso</h1>

    <form method="POST" action="{{ route('programs.update', $program->id) }}">
        @csrf
        @method('PUT')
        <input type="text" name="name" placeholder="Nome do curso" value="{{ $program->name }}">
        <input type="text" name="acronym" placeholder="Abreviatura" value="{{ $program->acronym }}">
        <button type="submit">Gravar</button>
    </form>
@endsection