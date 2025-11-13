@extends('layout.app')

@section('content')
    <h2 class="mb-2">{{ $students->students_name }}</h2>
    <h3 class="mb-4">{{ $students->major->major_code }} | {{ $students->major->major_name }} |
        {{ $students->major->major_faculty }}</h3>

    <div class="row">
        <div class="col">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Student NIM</th>
                        <th scope="col">Student Name</th>
                        <th scope="col">Student GPA</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>{{ $students->students_nim }}</td>
                        <td>{{ $students->students_name }}</td>
                        <td>{{ $students->students_gpa }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="col">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Course Code</th>
                        <th scope="col">Course Name</th>
                        <th scope="col">Credits</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($students->courses as $sc)
                        <tr>
                            <td>{{ $sc->course_code }}</td>
                            <td>{{ $sc->course_name }}</td>
                            <td>{{ $sc->course_credits }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <a href="{{ route('home') }}" class="btn btn-primary">Go Back</a>
@endsection
