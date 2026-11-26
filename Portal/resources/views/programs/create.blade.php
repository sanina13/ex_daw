@extends('layouts.app')

@section('content')
    <h1>Novo curso</h1>

    <form method="POST" action="{{ route('programs.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Nome do curso">
        <input type="text" name="acronym" placeholder="Abreviatura">
        <button type="submit">Gravar</button>
    </form>
@endsection