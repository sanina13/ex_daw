@extends('layouts.app')

@section('content')
    <h1>Cursos</h1>

    
    <a href="{{ route('programs.create') }}">Criar curso</a>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Sigla</th>
                <th></th> {{-- Alterar --}}
                <th></th> {{-- Remover --}}
            </tr>
        </thead>
        <tbody>
            @foreach ($programs as $program)
            <tr>
                <td>{{$program->name}}</td>
                <td>{{$program->acronym}}</td>

                <td>
                    <a href="{{ route('programs.edit', $program->id) }}">Alterar</a>
                </td>

                <td>
                    <form class="inline" method="POST" action="{{ route('programs.destroy', $program->id) }}">
                        @csrf 
                        @method('DELETE')
                        <button type="submit">Remover</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection