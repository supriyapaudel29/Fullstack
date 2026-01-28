@extends('layouts.master')

@section('content')

<h3>Edit Student</h3>

@if ($student)
<form method="post" action="?action=update&id={{ $student['id'] }}">
    <label>Name:</label><br>
    <input type="text" name="name" value="{{ $student['name'] }}" required><br><br>

    <button type="submit">Update</button>
</form>
@else
<p>Student not found.</p>
@endif

@endsection
