<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-6xl mx-auto mt-10">
    <div class="text-center mb-6">
        <img src="{{ asset('images/app-logo.png') }}" alt="School Logo" class="mx-auto h-20 mb-2">
        <h1 class="text-xl font-bold">HANOVER INSTITUTE</h1>
        <p class="text-gray-500 text-sm">Admin Panel</p>
    </div>
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.dashboard') }}"
        class="text-blue-600 hover:underline">
            ← Back to Dashboard
        </a>
    </div>
    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">All Courses</h2>

        <a href="{{ route('admin.courses.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Add Course
        </a>
    </div>

    <!-- EMPTY STATE -->
    @if($courses->isEmpty())
        <div class="bg-white p-6 rounded shadow text-gray-600">
            No courses have been created yet.
        </div>
    @else

    <!-- TABLE -->
    <div class="bg-white shadow rounded overflow-hidden">

        <table class="w-full text-left border-collapse">

            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 border">#</th>
                    <th class="p-3 border">Course Title</th>
                    <th class="p-3 border">Code</th>
                    <th class="p-3 border">Units</th>
                </tr>
            </thead>

            <tbody>

                @foreach($courses as $course)
                    <tr class="hover:bg-gray-50">

                        <td class="p-3 border">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-3 border font-semibold">
                            {{ $course->title }}
                        </td>

                        <td class="p-3 border text-gray-600">
                            {{ $course->code }}
                        </td>

                        <td class="p-3 border font-bold">
                            {{ $course->units }}
                        </td>

                    </tr>
                @endforeach

            </tbody>

        </table>

    </div>

    @endif

</div>

</body>
</html>