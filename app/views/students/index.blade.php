@extends('layouts.master')

@section('content')

<a href="?action=create">Add New Student</a>

<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Actions</th>
    </tr>

    @foreach ($students as $student)
        <tr>
            <td>{{ $student['id'] }}</td>
            <td>{{ $student['name'] }}</td>
            <td>
                <a href="?action=edit&id={{ $student['id'] }}">Edit</a> |
                <a href="?action=delete&id={{ $student['id'] }}">Delete</a>
            </td>
        </tr>
    @endforeach

</table>

@endsection
