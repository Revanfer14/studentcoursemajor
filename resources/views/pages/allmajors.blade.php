@extends('layout.app')

@section('content')
    <h2 class="mb-4">All Majors in BINUS</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">Major Code</th>
                <th scope="col">Major Name</th>
                <th scope="col">Major Faculty</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($majors as $major)
                <tr>
                    <td>{{ $major->major_code }}</td>
                    <td>{{ $major->major_name }}</td>
                    <td>{{ $major->major_faculty }}</td>
                    <td>
                        <a href="{{ route('majorsdetail', $major->major_name) }}" class="btn btn-primary">View Detail</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div>
        {{ $majors->links() }}
    </div>
@endsection
