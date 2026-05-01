<!DOCTYPE html>
<html>
<head>
    <title>Enter Results</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-7xl mx-auto mt-10">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">

        <div>
            <h2 class="text-3xl font-bold">Enter Results</h2>
            <p class="text-gray-500 text-sm">
                Select class and course, then enter scores.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="text-blue-600 hover:underline">
            ← Back to Dashboard
        </a>

    </div>

    <!-- SUCCESS -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- ERRORS -->
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- LOAD STUDENTS FORM -->
    <form method="POST"
          action="{{ route('admin.results.load') }}"
          class="bg-white p-6 rounded shadow mb-8">

        @csrf

        <h3 class="text-xl font-semibold mb-4">
            Load Students
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- LEVEL -->
            <div>
                <label class="block text-sm font-medium mb-1">
                    Level
                </label>

                <select name="level_id"
                        class="w-full border p-2 rounded"
                        required>

                    <option value="">Select Level</option>

                    @foreach($levels as $level)
                        <option value="{{ $level->id }}">
                            {{ $level->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- COURSE ASSIGNMENT -->
            <div>
                <label class="block text-sm font-medium mb-1">
                    Course
                </label>

                <select name="course_assignment_id"
                        class="w-full border p-2 rounded"
                        required>

                    <option value="">Select Course</option>

                    @foreach($assignments as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->course->code }}
                            -
                            {{ $item->course->title }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- BUTTON -->
            <div class="flex items-end">
                <button type="submit"
                        class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">
                    Load Students
                </button>
            </div>

        </div>

    </form>

    <!-- RESULTS ENTRY TABLE -->
    @isset($students)

        <!-- COURSE INFO -->
        <div class="bg-blue-50 border border-blue-200 p-4 rounded mb-4">

            <h3 class="font-bold text-lg mb-2">
                {{ $assignment->course->code }}
                -
                {{ $assignment->course->title }}
            </h3>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">

                <div>
                    <span class="font-semibold">Units:</span>
                    {{ $assignment->course->units }}
                </div>

                <div>
                    <span class="font-semibold">Students:</span>
                    {{ $students->count() }}
                </div>

                <div>
                    <span class="font-semibold">Level:</span>
                    {{ $students->first()->level->name ?? 'N/A' }}
                </div>

                <div>
                    <span class="font-semibold">Ready:</span>
                    Enter scores below
                </div>

            </div>

        </div>

        <form method="POST"
              action="{{ route('admin.results.store') }}">

            @csrf

            <input type="hidden"
                   name="course_assignment_id"
                   value="{{ $assignment->id }}">

            <div class="bg-white rounded shadow overflow-hidden">

                <table class="w-full border-collapse">

                    <thead class="bg-gray-200">
                        <tr>
                            <th class="p-3 border text-left">#</th>
                            <th class="p-3 border text-left">Matric No</th>
                            <th class="p-3 border text-left">Student Name</th>
                            <th class="p-3 border text-left">CA (30%)</th>
                            <th class="p-3 border text-left">Exam (70%)</th>
                        </tr>
                    </thead>

                    <tbody>

                    @foreach($students as $student)

                        <tr class="hover:bg-gray-50">

                            <!-- SERIAL -->
                            <td class="p-3 border">
                                {{ $loop->iteration }}
                            </td>

                            <!-- MATRIC -->
                            <td class="p-3 border font-medium text-gray-700">
                                {{ $student->matric_number }}
                            </td>

                            <!-- NAME -->
                            <td class="p-3 border">

                                {{ $student->name }}

                                <input type="hidden"
                                       name="results[{{ $loop->index }}][student_id]"
                                       value="{{ $student->id }}">
                            </td>

                            <!-- CA -->
                            <td class="p-3 border">
                                <input type="number"
                                       name="results[{{ $loop->index }}][ca_score]"
                                       class="w-full border p-2 rounded"
                                       min="0"
                                       max="30"
                                       required>
                            </td>

                            <!-- EXAM -->
                            <td class="p-3 border">
                                <input type="number"
                                       name="results[{{ $loop->index }}][exam_score]"
                                       class="w-full border p-2 rounded"
                                       min="0"
                                       max="70"
                                       required>
                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

            <!-- SAVE BUTTON -->
            <div class="mt-5">
                <button type="submit"
                        class="bg-green-600 text-white px-8 py-3 rounded hover:bg-green-700">
                    Save Results
                </button>
            </div>

        </form>

    @endisset

</div>

</body>
</html>