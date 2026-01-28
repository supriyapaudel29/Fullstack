@extends('layouts.master')

@section('content')

<h3>Add Student</h3>

<form method="post" action="?action=store">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <button type="submit">Save</button>
</form>

@endsection
