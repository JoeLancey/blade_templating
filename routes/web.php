<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/student', function () {
    return view('student', [
        'name' => 'Juan Dela Cruz',
        'course' => 'BSIT',
        'subjects' => [
            'Programming',
            'Database',
            'Networking',
            'Web Development',
            'Data Structures'
        ],
        'isEnrolled' => true
    ]);
});


Route::get('/student', function () {
    return view('student', [
        'name' => 'Juan Dela Cruz',
        'course' => 'BSIT',
        'year' => '2nd Year',
        'studentId' => '2024-00123',
        'subjects' => [
            'Programming',
            'Database',
            'Networking',
            'Web Development',
            'Data Structures'
        ],
        'isEnrolled' => true
    ]);
});