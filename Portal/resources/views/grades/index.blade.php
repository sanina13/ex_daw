
@extends('layouts.app')

@section('content')
    <h1>Notas</h1>

    <a href="{{ route('grades.create') }}">Adicionar Nota</a>

    <table>
        <thead>
            <tr>
                <th>Aluno</th>
                <th>Nota</th>
                <th>UC</th>
                <th>Curso</th>
                <th>Alterar</th>
                <th>Remover</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($grades as $grade)
                <tr>
                    <td>{{ $grade->student->name }}</td>
                    <td>{{ $grade->grade }}</td>
                    <td>{{ $grade->course->name }}</td>
                    <td>{{ $grade->course->program->name }}</td>

                    <td>
                        <a href="{{ route('grades.edit', $grade->id) }}">Alterar</a>
                    </td>

                    <td>
                        <form method="POST" action="{{ route('grades.destroy', $grade->id) }}">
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
