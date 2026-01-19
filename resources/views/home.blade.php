@extends('components.layout')

@section('title', 'Welcome to the Student Portal')

@section('content')
    <div class="text-center py-12">
        <h1 class="text-5xl font-bold text-gray-800 mb-4">Welcome to the Student Portal</h1>
        <p class="text-xl text-gray-600 mb-6">Manage and track student information efficiently. This portal allows you to
            view, edit, and manage student records with ease.</p>
        <p class="text-lg text-gray-500 mb-8">Get started by viewing the student list or adding new students to the system.
        </p>
        <a href="{{ url('/students') }}"
            class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition">
            View Student List
        </a>
    </div>
@endsection
