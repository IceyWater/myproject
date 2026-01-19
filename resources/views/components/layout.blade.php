<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Portal')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-900">
    <header class="bg-white shadow-md py-4">
        <div class="container mx-auto flex justify-between items-center px-6">
            <a href="/">
                <h1 class="text-2xl font-bold text-blue-600">Student Portal</h1>
            </a>
            <nav>
                <ul class="flex space-x-6">
                    <li><a href="{{ url('/') }}" class="hover:text-blue-500 font-medium">Home</a></li>
                    <li><a href="{{ url('/students') }}" class="hover:text-blue-500 font-medium">Students</a></li>
                    <li><a hsref="{{ url('/student/create') }}" class="hover:text-blue-500 font-medium">Add Student</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container mx-auto mt-8 px-6">
        @yield('content')
    </main>
</body>

</html>
