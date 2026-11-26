
@extends('layouts.app')

@section('content')
    <h1>Unidades Curriculares</h1>

    <a href="{{ route('courses.create') }}">Criar UC</a>

    <table>
        <thead>
            <tr>
                <th>UC</th>
                <th>Curso</th>
                <th>Alterar</th>
                <th>Remover</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($courses as $course)
                <tr>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->program->name }}</td>

                    <td>
                        <a href="{{ route('courses.edit', $course->id) }}">
                            Alterar
                        </a>
                    </td>

                    <td>
                        <form method="POST"
                              action="{{ route('courses.destroy', $course->id) }}">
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
