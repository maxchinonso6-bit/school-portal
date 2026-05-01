<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Dashboard | Hanover Institute</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&family=merriweather:400,700,900" rel="stylesheet" />

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Merriweather', 'serif']
                    },
                    colors: {
                        brand: '#1e40af'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-72 bg-gray-900 text-white flex flex-col">

        <!-- LOGO -->
        <div class="p-6 border-b border-gray-800 flex items-center gap-3">
            <img src="{{ asset('images/app-logo.png') }}" class="h-10 w-10">
            <div>
                <h1 class="font-heading text-lg text-blue-400">HANOVER</h1>
                <p class="text-xs text-gray-400">Admin Panel</p>
            </div>
        </div>

        <!-- NAV -->
        <nav class="p-6 space-y-6 text-sm">

            <a href="{{ route('admin.dashboard') }}" class="block text-blue-400 font-semibold">
                Dashboard
            </a>

            <div>
                <p class="text-gray-500 uppercase text-xs mb-2">Academic</p>
                <div class="space-y-2 ml-2">
                    <a href="{{ route('admin.sessions.index') }}" class="block hover:text-blue-300">Sessions</a>
                    <a href="{{ route('admin.levels.index') }}" class="block hover:text-blue-300">Levels</a>
                    <a href="{{ route('admin.semesters.index') }}" class="block hover:text-blue-300">Semesters</a>
                </div>
            </div>

            <div>
                <p class="text-gray-500 uppercase text-xs mb-2">Management</p>
                <div class="space-y-2 ml-2">
                    <a href="{{ route('admin.students.index') }}" class="block hover:text-blue-300">Students</a>
                    <a href="{{ route('admin.courses.index') }}" class="block hover:text-blue-300">Courses</a>
                    <a href="{{ route('admin.course-assignments.index') }}" class="block hover:text-blue-300">Assignments</a>
                </div>
            </div>

            <div>
                <p class="text-gray-500 uppercase text-xs mb-2">Results</p>
                <div class="space-y-2 ml-2">
                    <a href="{{ route('admin.results.create') }}" class="block hover:text-blue-300">Enter Results</a>
                    <a href="{{ route('admin.results.index') }}" class="block hover:text-blue-300">View Results</a>
                </div>
            </div>

        </nav>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 p-8">

        <!-- HEADER -->
        <div class="mb-8">
            <h1 class="text-3xl font-heading font-bold text-gray-800">
                Admin Dashboard
            </h1>
            <p class="text-gray-500">Overview of system performance</p>
        </div>

        <!-- STATS -->
        <div class="grid grid-cols-4 gap-6 mb-10">

            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-gray-500 text-sm">Students</p>
                <h2 class="text-2xl font-bold text-blue-600">{{ $students ?? 0 }}</h2>
            </div>

            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-gray-500 text-sm">Courses</p>
                <h2 class="text-2xl font-bold text-blue-600">{{ $courses ?? 0 }}</h2>
            </div>

            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-gray-500 text-sm">Levels</p>
                <h2 class="text-2xl font-bold text-blue-600">{{ $levels ?? 0 }}</h2>
            </div>

            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-gray-500 text-sm">Session</p>
                <h2 class="text-2xl font-bold text-blue-600">{{ $session ?? 'N/A' }}</h2>
            </div>

        </div>

        <!-- QUICK ACTIONS -->
        <div class="bg-white p-6 rounded-xl shadow mb-10">

            <h2 class="font-heading text-xl font-bold mb-4">Quick Actions</h2>

            <div class="grid grid-cols-3 gap-4 text-center">

                <a href="{{ route('admin.students.index') }}" class="bg-blue-600 text-white p-4 rounded-lg">
                    Students
                </a>

                <a href="{{ route('admin.courses.index') }}" class="bg-blue-600 text-white p-4 rounded-lg">
                    Courses
                </a>

                <a href="{{ route('admin.results.index') }}" class="bg-blue-600 text-white p-4 rounded-lg">
                    Results
                </a>

            </div>

        </div>

        <!-- TABLE -->
        <div class="bg-white p-6 rounded-xl shadow">

            <h2 class="font-heading text-xl font-bold mb-4">Top Performers</h2>

            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left border-b">
                        <th class="p-2">Level</th>
                        <th class="p-2">Student</th>
                        <th class="p-2">CGPA</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topStudents ?? [] as $top)
                        <tr class="border-b">
                            <td class="p-2">{{ $top->level->name }}</td>
                            <td class="p-2">{{ $top->name }}</td>
                            <td class="p-2 text-blue-600 font-semibold">
                                {{ number_format($top->cgpa, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-4 text-center text-gray-500">
                                No data available
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </main>

</div>

</body>
</html>