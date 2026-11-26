@extends('layouts.app')

@section('content')
    <h1>Lista de Estudantes</h1>

    
    <a href="{{ route('students.create') }}">Adicionar Estudante</a>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Número</th>
                <th>Email</th>
                <th>Curso</th>
                <th>Alterar</th>
                <th>Remover</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $student->number }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->program->name }}</td>

                <td>
                <a href="{{ route('students.edit', $student->id) }}">Alterar</a>
                </td>
                <td>
                    <form class="inline" method="POST" action="{{ route('students.destroy', $student->id) }}">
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