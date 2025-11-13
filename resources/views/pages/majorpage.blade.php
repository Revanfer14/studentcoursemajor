@extends('layout.app')

@section('content')
    <h2 class="mb-4">{{ $majornya }}</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">NIM</th>
                <th scope="col">Name</th>
                <th scope="col">GPA</th>
                <th scope="col">Major</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->students_nim }}</td>
                    <td>{{ $student->students_name }}</td>
                    <td>{{ $student->students_gpa }}</td>
                    <td>{{ $student->major->major_name ?? 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div>
        {{ $students->links() }}
    </div>
@endsection
