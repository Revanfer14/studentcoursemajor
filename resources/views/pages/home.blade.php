@extends('layout.app')

@section('content')
    <h2 class="mb-4">All Students in BINUS</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">NIM</th>
                <th scope="col">Name</th>
                <th scope="col">GPA</th>
                <th scope="col">Major</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->students_nim }}</td>
                    <td>{{ $student->students_name }}</td>
                    <td>{{ $student->students_gpa }}</td>
                    <td>{{ $student->major->major_name ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('studentdetail', $student->id) }}" class="btn btn-primary">View Detail</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div>
        {{ $students->links() }}
    </div>
@endsection
