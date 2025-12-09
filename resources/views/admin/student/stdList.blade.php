<!-- resources/views/admin/student/stdList.blade.php -->

@extends('layouts.app')

@section('content')
    <div class="container-fluid" style="width: 98%; margin: auto;">
        <h2>Student List</h2>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <table class="table table-bordered" style="width: 98%; margin: auto;">
            <thead>
                <tr>
                    <th>StudentID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Father's Name</th>
                    <th>Mother's Name</th>
                    <th>Birthdate</th>
                    <th>Gender</th>
                    <th>Nationality</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>{{ $student->StudentID }}</td>
                        <td>{{ $student->FName }}</td>
                        <td>{{ $student->LName }}</td>
                        <td>{{ $student->Father }}</td>
                        <td>{{ $student->Mother }}</td>
                        <td>{{ $student->Birthdate }}</td>
                        <td>{{ $student->gender->GenderName }}</td>
                        <td>{{ $student->nationality->NationalityName }}</td>
                        <td>{{ $student->Phone }}</td>
                        <td>{{ $student->Address }}</td>
                        <td>
                            <a href="{{ route('student.edit', $student->StudentID) }}" class="btn btn-sm btn-success">Edit</a>
                            
                            <form action="{{ route('student.destroy', $student->StudentID) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?')">Del</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
