@extends('components.layout')

@section('title', 'Add Student')

@section('content')
    <div class="max-w-2xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-800 mb-6">Add New Student</h1>

        <form method="POST" action="{{ url('/student/store') }}" class="bg-white rounded-lg shadow-md p-8">
            @csrf

            <div class="mb-6">
                <label for="name" class="block text-gray-700 font-semibold mb-2">Name</label>
                <input type="text" id="name" name="name"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter student name" required>
            </div>

            <div class="mb-6">
                <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                <input type="email" id="email" name="email"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter student email" required>
            </div>

            <div class="mb-6">
                <label for="course" class="block text-gray-700 font-semibold mb-2">Course</label>
                <input type="text" id="course" name="course"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter course name" required>
            </div>

            <div class="mb-8">
                <label for="year" class="block text-gray-700 font-semibold mb-2">Year Level</label>
                <input type="number" id="year" name="year"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter year level" min="1" max="4" required>
            </div>

            <div class="flex gap-4">
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded transition">
                    Add Student
                </button>
                <a href="{{ url('/students') }}"
                    class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
