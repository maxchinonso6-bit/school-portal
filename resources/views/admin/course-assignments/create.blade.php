<!DOCTYPE html>
<html>
<head>
    <title>Assign Course</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded shadow">

    <div class="flex justify-between mb-6">
        <h2 class="text-2xl font-bold">Assign Course</h2>

        <a href="{{ route('admin.course-assignments.index') }}"
           class="text-blue-600 hover:underline">
            View Assignments
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.course-assignments.store') }}">
        @csrf

        <div class="mb-4">
            <label>Course</label>
            <select name="course_id" class="w-full border p-2 rounded">
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">
                        {{ $course->code }} - {{ $course->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label>Academic Session</label>
            <select name="academic_session_id" class="w-full border p-2 rounded">
                @foreach($sessions as $session)
                    <option value="{{ $session->id }}">
                        {{ $session->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label>Semester</label>
            <select name="semester_id" class="w-full border p-2 rounded">
                @foreach($semesters as $semester)
                    <option value="{{ $semester->id }}">
                        {{ ucfirst($semester->name) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-6">
            <label>Level</label>
            <select name="level_id" class="w-full border p-2 rounded">
                @foreach($levels as $level)
                    <option value="{{ $level->id }}">
                        {{ $level->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Assign Course
        </button>

    </form>

</div>

</body>
</html>