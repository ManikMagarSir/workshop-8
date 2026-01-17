@extends('layout')
@section('title','Create Employee')

@section('content')
<h3>Add New Employee</h3>

<form method="post" action="index.php?action=store">
    <label>Full Name</label>
    <input type="text" name="name" placeholder="Ex: John Doe" required>

    <label>Job Title</label>
    <input type="text" name="title" placeholder="Ex: Web Developer" required>

    <label>Skills</label>
    <input type="text" name="skills" placeholder="Ex: PHP, MySQL, HTML" required>

    <button type="submit">Save Employee</button>
</form>

<div style="text-align: center; margin-top: 15px;">
    <a href="index.php" style="color: #777;">Cancel</a>
</div>
@endsection