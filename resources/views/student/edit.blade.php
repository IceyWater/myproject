@extends('components.layout')

@section('title', 'Edit Student')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-4xl font-bold text-gray-800 mb-6">Edit Student</h1>
    
    @if($student)
    <form method="POST" action="{{ url('/student/' . $student['id'] . '/update') }}" class="bg-white rounded-lg shadow-md p-8">
        @csrf
        @method('PUT')
        
        <div class="mb-6">
            <label for="name" class="block text-gray-700 font-semibold mb-2">Name</label>
            <input type="text" id="name" name="name" value="{{ $student['name'] }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>
        
        <div class="mb-6">
            <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
            <input type="email" id="email" name="email" value="{{ $student['email'] }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>
        
        <div class="mb-6">
            <label for="course" class="block text-gray-700 font-semibold mb-2">Course</label>
            <input type="text" id="course" name="course" value="{{ $student['course'] }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>
        
        <div class="mb-8">
            <label for="year" class="block text-gray-700 font-semibold mb-2">Year Level</label>
            <input type="number" id="year" name="year" value="{{ $student['year'] }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" min="1" max="4" required>
        </div>
        
        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded transition">
                Update
            </button>
            <a href="{{ url('/students') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded transition">
                Cancel
            </a>
        </div>
    </form>
    @else
    <div class="bg-white rounded-lg shadow-md p-8">
        <p class="text-red-600 text-lg">Student not found.</p>
        <a href="{{ url('/students') }}" class="inline-block bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded transition mt-4">
            Back to Student List
        </a>
    </div>
    @endif
</div>
@endsection