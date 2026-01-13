<?php

use Illuminate\Support\Facades\Route;

$students = [
    1 => ['id' => 1, 'name' => 'Jerry', 'email' => 'jryn@emayl.cum', 'course' => 'BSCS', 'year' => 2],
    2 => ['id' => 2, 'name' => 'Ignacio', 'email' => 'fweeh@emayl.cum', 'course' => 'BSCS', 'year' => 2],
    3 => ['id' => 3, 'name' => 'Roblox', 'email' => '234sd@emayl.cum', 'course' => 'BSCS', 'year' => 2],
    4 => ['id' => 4, 'name' => 'Wizzard', 'email' => 'ddd@emayl.cum', 'course' => 'BSCS', 'year' => 2],
    5 => ['id' => 5, 'name' => 'Nayneleven', 'email' => 'nayneleven@emayl.cum', 'course' => 'BSCS', 'year' => 2],
    6 => ['id' => 6, 'name' => 'Sixseven', 'email' => 'sixseven@emayl.cum', 'course' => 'BSCS', 'year' => 2],
    7 => ['id' => 7, 'name' => 'Maxmax', 'email' => 'maxmax@emayl.cum', 'course' => 'BSCS', 'year' => 2],
    8 => ['id' => 8, 'name' => 'Hermy', 'email' => 'jhermyn@emayl.cum', 'course' => 'BSCS', 'year' => 2],
];

Route::get('/', function () {
    return view('home');
});

Route::get('/students', function () use ($students) {
    return view('student.index', ['students' => $students]);
});

Route::get('/student/create', function () {
    return view('student.create');
});

Route::get('/student/{id}', function ($id) use ($students) {
    $student = $students[$id] ?? null;
    return view('student.show', ['student' => $student]);
});

Route::get('/student/{id}/edit', function ($id) use ($students) {
    $student = $students[$id] ?? null;
    return view('student.edit', ['student' => $student]);
});

Route::post('/student/store', function () {
    return redirect('/students')->with('success', 'Student added successfully!');
});

Route::post('/student/{id}/update', function ($id) {
    return redirect('/students')->with('success', 'Student updated successfully!');
});
