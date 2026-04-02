@extends('layouts.app')

@section('content')

    <h2>Student Information</h2>
    <p><strong>Name:</strong> {{ $name }}</p>
    <p><strong>Course:</strong> {{ $course }}</p>
    <p><strong>Year:</strong> {{ $year }}</p>
    <p><strong>Student ID:</strong> {{ $studentId }}</p>

    <p>@upper('welcome to your dashboard')</p>
    <p>@lower('HAVE A GREAT SEMESTER')</p>

    <h2>Subjects</h2>

    @if($isEnrolled)
        <ul>
            @foreach($subjects as $subject)
                <li>{{ $subject }}</li>
            @endforeach
        </ul>
    @else
        <p>You are not enrolled.</p>
    @endif

@endsection