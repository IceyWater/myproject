@extends('layout')

@section('title', 'Student List')

@section('content')
    <div class="mb-6">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Student List</h1>
        <a href="{{ url('/student/create') }}"
            class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition">
            + Add New Student
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-200 border-b">
                <tr>
                    <th class="px-6 py-3 text-left font-semibold text-gray-700">Name</th>
                    <th class="px-6 py-3 text-left font-semibold text-gray-700">Course</th>
                    <th class="px-6 py-3 text-left font-semibold text-gray-700">Year Level</th>
                    <th class="px-6 py-3 text-center font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-800">{{ $student['name'] }}</td>
                        <td class="px-6 py-4 text-gray-800">{{ $student['course'] }}</td>
                        <td class="px-6 py-4 text-gray-800">{{ $student['year'] }}</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ url('/student/' . $student['id']) }}"
                                class="text-blue-600 hover:text-blue-800 font-semibold mr-4">View</a>
                            <a href="{{ url('/student/' . $student['id'] . '/edit') }}"
                                class="text-orange-600 hover:text-orange-800 font-semibold">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
