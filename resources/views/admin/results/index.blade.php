{{-- resources/views/admin/results/index.blade.php --}}

<!DOCTYPE html>
<html>
<head>
    <title>Class Result Broadsheet</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-7xl mx-auto py-8">

    <!-- HEADER -->
    <div class="bg-white shadow rounded p-6 mb-6">
        <div class="flex justify-between items-center">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Class Result Broadsheet
                </h1>

                <p class="text-gray-500 mt-1">
                    {{ $level->name ?? 'Level' }}
                    |
                    {{ $session->name ?? 'Academic Session' }}
                    |
                    {{ $semester->name ?? 'Semester' }}
                </p>
            </div>

            <a href="{{ route('admin.results.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Enter Results
            </a>

        </div>
    </div>

    <!-- TABLE -->
    <div class="bg-white shadow rounded overflow-x-auto">

        <table class="min-w-full border-collapse text-sm">

            <thead class="bg-gray-800 text-white">

                <tr>

                    <th class="border p-3">S/N</th>
                    <th class="border p-3 text-left">Name</th>
                    <th class="border p-3 text-left">Matric No</th>

                    @foreach($courses as $course)
                        <th class="border p-3">
                            {{ $course->code }}
                        </th>
                    @endforeach

                    <th class="border p-3">Total</th>
                    <th class="border p-3">Average</th>
                    <th class="border p-3">GPA</th>
                    <th class="border p-3">CGPA</th>
                    <th class="border p-3">Position</th>

                </tr>

            </thead>

            <tbody>

            @forelse($students as $student)

                <tr class="hover:bg-gray-50">

                    <!-- SERIAL -->
                    <td class="border p-2 text-center">
                        {{ $loop->iteration }}
                    </td>

                    <!-- NAME -->
                    <td class="border p-2">
                        {{ $student->name }}
                    </td>

                    <!-- MATRIC -->
                    <td class="border p-2">
                        {{ $student->matric_number }}
                    </td>

                    <!-- COURSE SCORES -->
                    @foreach($courses as $course)

                        @php
                            $result = $student->results
                                ->where('course_assignment_id', $course->assignment_id)
                                ->first();
                        @endphp

                        <td class="border p-2 text-center">

                            {{ $result->total ?? '-' }}

                        </td>

                    @endforeach

                    <!-- TOTAL -->
                    <td class="border p-2 text-center font-semibold">
                        {{ $student->total_score }}
                    </td>

                    <!-- AVG -->
                    <td class="border p-2 text-center">
                        {{ number_format($student->average_score, 2) }}
                    </td>

                    <!-- GPA -->
                    <td class="border p-2 text-center">
                        {{ number_format($student->gpa, 2) }}
                    </td>

                    <!-- CGPA -->
                    <td class="border p-2 text-center">
                        {{ number_format($student->cgpa, 2) }}
                    </td>

                    <!-- POSITION -->
                    <td class="border p-2 text-center font-bold">
                        {{ $student->position }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="{{ count($courses) + 8 }}"
                        class="p-6 text-center text-gray-500">
                        No results available.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>