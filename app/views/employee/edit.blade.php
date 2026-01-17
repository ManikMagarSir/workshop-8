@extends('layout')
@section('title','Edit Employee')

@section('content')
<h3>Edit Employee</h3>

<form method="post" action="index.php?action=update">
    <input type="hidden" name="id" value="{{ $employee['id'] }}">

    <label>Full Name</label>
    <input type="text" name="name" value="{{ $employee['name'] }}" required>

    <label>Job Title</label>
    <input type="text" name="title" value="{{ $employee['title'] }}" required>

    <label>Skills</label>
    <input type="text" name="skills" value="{{ $employee['skills'] }}" required>

    <button type="submit">Update Employee</button>
</form>

<div style="text-align: center; margin-top: 15px;">
    <a href="index.php" style="color: #777;">Cancel</a>
</div>
@endsection