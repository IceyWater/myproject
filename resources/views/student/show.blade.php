@extends('components.layout')

@section('title', 'Student Profile')

@section('content')
    <div class="max-w-2xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-800 mb-6">Student Profile</h1>

        @if ($student)
            <div class="bg-white rounded-lg shadow-md p-8">
                <div class="mb-6">
                    <h2 class="text-gray-600 font-semibold text-sm uppercase tracking-wide">Name</h2>
                    <p class="text-2xl text-gray-800 font-bold mt-2">{{ $student['name'] }}</p>
                </div>

                <div class="mb-6">
                    <h2 class="text-gray-600 font-semibold text-sm uppercase tracking-wide">Email</h2>
                    <p class="text-lg text-gray-800 mt-2">{{ $student['email'] }}</p>
                </div>

                <div class="mb-6">
                    <h2 class="text-gray-600 font-semibold text-sm uppercase tracking-wide">Course</h2>
                    <p class="text-lg text-gray-800 mt-2">{{ $student['course'] }}</p>
                </div>

                <div class="mb-8">
                    <h2 class="text-gray-600 font-semibold text-sm uppercase tracking-wide">Year Level</h2>
                    <p class="text-lg text-gray-800 mt-2">{{ $student['year'] }}</p>
                </div>

                <div class="flex gap-4">
                    <a href="{{ url('/students') }}"
                        class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded transition">
                        Back to Student List
                    </a>
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-md p-8">
                <p class="text-red-600 text-lg">Student not found.</p>
                <a href="{{ url('/students') }}"
                    class="inline-block bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded transition mt-4">
                    Back to Student List
                </a>
            </div>
        @endif
    </div>
@endsection
