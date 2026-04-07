<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-blue-800 text-white p-5">
        <h2 class="text-2xl font-bold mb-8">Student Panel</h2>

        <ul class="space-y-4">
            <li><a href="/student/dashboard" class="block hover:text-gray-300">Dashboard</a></li>
            <li><a href="#" class="block hover:text-gray-300">My Results</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">

        <h1 class="text-3xl font-bold mb-6">Welcome, Student</h1>

        <!-- Filter -->
        <div class="bg-white p-6 rounded shadow mb-6">
            <h2 class="text-xl font-bold mb-4">Filter Results</h2>

            <div class="grid grid-cols-2 gap-4">
                <select class="border p-2 rounded">
                    <option>Select Level</option>
                </select>

                <select class="border p-2 rounded">
                    <option>Select Semester</option>
                </select>
            </div>
        </div>

        <!-- Results Table -->
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-bold mb-4">My Results</h2>

            <table class="w-full border">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="p-2">Course</th>
                        <th class="p-2">Score</th>
                        <th class="p-2">Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="p-2">Math</td>
                        <td class="p-2">75</td>
                        <td class="p-2">A</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>

</div>

</body>
</html>
