@extends('layouts.app')

@section('content')
    <h1>Nova UC</h1>

    <form method="POST" action="{{ route('courses.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Nome da UC">
        <select name="program_id">
            @foreach ($programs as $program)
                <option value="{{ $program->id }}">{{ $program->name }}</option>
            @endforeach
        </select>
        <button type="submit">Gravar</button>
    </form>
@endsection