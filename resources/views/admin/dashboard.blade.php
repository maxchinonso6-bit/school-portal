<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-gray-900 text-white p-5">

        <h2 class="text-2xl font-bold mb-8">Admin Panel</h2>

        <nav class="space-y-6">

            <a href="#" class="block hover:text-gray-300">Dashboard</a>

            <!-- Academic Setup -->
            <div>
                <p class="text-gray-400 text-sm mb-2">Academic Setup</p>
                <ul class="space-y-2 ml-2">
                    <li><a href="#" class="hover:text-gray-300">Sessions</a></li>
                    <li><a href="#" class="hover:text-gray-300">Semesters</a></li>
                    <li><a href="#" class="hover:text-gray-300">Levels</a></li>
                </ul>
            </div>

            <!-- Management -->
            <div>
                <p class="text-gray-400 text-sm mb-2">Management</p>
                <ul class="space-y-2 ml-2">
                    <li><a href="#" class="hover:text-gray-300">Students</a></li>
                    <li><a href="#" class="hover:text-gray-300">Courses</a></li>
                </ul>
            </div>

            <!-- Results -->
            <div>
                <p class="text-gray-400 text-sm mb-2">Results</p>
                <ul class="space-y-2 ml-2">
                    <li><a href="#" class="hover:text-gray-300">Enter Results</a></li>
                    <li><a href="#" class="hover:text-gray-300">View Results</a></li>
                    <li><a href="#" class="hover:text-gray-300">CGPA / Rankings</a></li>
                </ul>
            </div>

        </nav>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-6">

        <!-- HEADER -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold">Admin Dashboard</h1>
            <p class="text-gray-500">Academic system control center</p>
        </div>

        <!-- QUICK STATS -->
        <div class="grid grid-cols-4 gap-4 mb-8">

            <div class="bg-white p-4 rounded shadow">
                <p class="text-gray-500">Students</p>
                <h2 class="text-2xl font-bold">{{ $students ?? 0 }}</h2>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <p class="text-gray-500">Courses</p>
                <h2 class="text-2xl font-bold">{{ $courses ?? 0 }}</h2>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <p class="text-gray-500">Results</p>
                <h2 class="text-2xl font-bold">{{ $results ?? 0 }}</h2>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <p class="text-gray-500">Active Session</p>
                <h2 class="text-2xl font-bold">{{ $session ?? 'N/A' }}</h2>
            </div>

        </div>

        <!-- CORE ACTION PANELS -->
        <div class="grid grid-cols-3 gap-6">

            <!-- SESSION -->
            <div class="bg-white p-5 rounded shadow">
                <h3 class="font-bold mb-3">Create Session</h3>
                <form>
                    <input type="text" placeholder="e.g 2025/2026"
                           class="border p-2 w-full mb-3 rounded">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded w-full">
                        Save Session
                    </button>
                </form>
            </div>

            <!-- COURSE -->
            <div class="bg-white p-5 rounded shadow">
                <h3 class="font-bold mb-3">Create Course</h3>
                <form>
                    <input type="text" placeholder="Course Name"
                           class="border p-2 w-full mb-2 rounded">

                    <input type="text" placeholder="Course Code"
                           class="border p-2 w-full mb-2 rounded">

                    <button class="bg-green-600 text-white px-4 py-2 rounded w-full">
                        Save Course
                    </button>
                </form>
            </div>

            <!-- STUDENT -->
            <div class="bg-white p-5 rounded shadow">
                <h3 class="font-bold mb-3">Create Student</h3>
                <form>
                    <input type="text" placeholder="Student Name"
                           class="border p-2 w-full mb-2 rounded">

                    <input type="text" placeholder="Matric Number"
                           class="border p-2 w-full mb-2 rounded">

                    <button class="bg-purple-600 text-white px-4 py-2 rounded w-full">
                        Add Student
                    </button>
                </form>
            </div>

        </div>

        <!-- RESULTS SECTION -->
        <div class="bg-white p-5 mt-8 rounded shadow">

            <h3 class="font-bold mb-4">Enter Results</h3>

            <form class="grid grid-cols-4 gap-3">

                <select class="border p-2 rounded">
                    <option>Select Student</option>
                </select>

                <select class="border p-2 rounded">
                    <option>Select Course</option>
                </select>

                <input type="number" placeholder="Score"
                       class="border p-2 rounded">

                <button class="bg-red-600 text-white rounded px-4">
                    Submit
                </button>

            </form>

        </div>

    </main>

</div>

</body>
</html>