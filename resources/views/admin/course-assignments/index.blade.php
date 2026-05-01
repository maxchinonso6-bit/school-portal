<!DOCTYPE html>
<html>
<head>
    <title>Course Assignments</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-7xl mx-auto mt-10">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Course Assignments</h2>

        <a href="{{ route('admin.course-assignments.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Assign Course
        </a>
    </div>

 
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif


    @if($assignments->isEmpty())
        <div class="bg-white p-6 rounded shadow text-gray-600">
            No course assignments yet.
        </div>
    @else

  
    <div class="bg-white shadow rounded overflow-hidden">

        <table class="w-full text-left border-collapse">

            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 border">#</th>
                    <th class="p-3 border">Course</th>
                    <th class="p-3 border">Code</th>
                    <th class="p-3 border">Units</th>
                    <th class="p-3 border">Level</th>
                    <th class="p-3 border">Semester</th>
                    <th class="p-3 border">Session</th>
                </tr>
            </thead>

            <tbody>

                @foreach($assignments as $assignment)
                    <tr class="hover:bg-gray-50">

                        <td class="p-3 border">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-3 border font-semibold">
                            {{ $assignment->course->title }}
                        </td>

                        <td class="p-3 border text-gray-600">
                            {{ $assignment->course->code }}
                        </td>

                        <td class="p-3 border">
                            {{ $assignment->course->units }}
                        </td>

                        <td class="p-3 border">
                            {{ $assignment->level->name }}
                        </td>

                        <td class="p-3 border">
                            {{ ucfirst($assignment->semester->name) }}
                        </td>

                        <td class="p-3 border">
                            {{ $assignment->session->name }}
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