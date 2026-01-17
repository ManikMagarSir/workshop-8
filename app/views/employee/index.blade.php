@extends('layout')

@section('title','Employee List')

@section('content')
    <a href="index.php?action=create" class="btn-add">+ Add New Employee</a>

    @if(empty($employees))
        <p style="text-align:center; color: #777;">No employees found in database.</p>
    @else
        <ul>
        @foreach ($employees as $e)
            <li>
                <div style="font-size: 1.1em;">
                    <strong>{{ $e['name'] }}</strong>
                </div>
                <div style="color: #666; font-size: 0.9em;">
                    {{ $e['title'] }}
                </div>
                <div style="margin-top: 5px; color: #888; font-size: 0.85em;">
                    <em>Skills: {{ $e['skills'] }}</em>
                </div>
                
                <div class="actions">
                    <a href="index.php?action=edit&id={{ $e['id'] }}">Edit</a> | 
                    <a href="index.php?action=delete&id={{ $e['id'] }}" class="delete-link" onclick="return confirm('Are you sure?')">Delete</a>
                </div>
            </li>
        @endforeach
        </ul>
    @endif
@endsection