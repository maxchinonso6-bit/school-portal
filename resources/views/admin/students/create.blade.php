<!DOCTYPE html>
<html>
<head>
    <title>Create Student</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&family=merriweather:400,700,900" rel="stylesheet" />
</head>

<body class="bg-gray-100">

<div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded shadow">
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
    <div class="flex justify-between mb-6">
        <h2 class="text-2xl font-bold">Create Student</h2>

        <a href="{{ route('admin.students.index') }}"
           class="text-blue-600 hover:underline">
            View Students
        </a>
    </div>

    <!-- ERRORS -->
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM -->
    <form method="POST" action="{{ route('admin.students.store') }}">
        @csrf

        <!-- NAME -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">Student Name</label>
            <input type="text" name="name"
                   value="{{ old('name') }}"
                   class="w-full border p-2 rounded"
                   required>
        </div>

        <!-- MATRIC -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">Matric Number</label>
            <input type="text" name="matric_number"
                   value="{{ old('matric_number') }}"
                   class="w-full border p-2 rounded">
            <small class="text-gray-500">
                Leave empty to auto-generate
            </small>
        </div>

        <!-- LEVEL -->
        <div class="mb-6">
            <label class="block font-semibold mb-1">Level</label>
            <select name="level_id" class="w-full border p-2 rounded" required>
                <option value="">-- Select Level --</option>

                @foreach($levels as $level)
                    <option value="{{ $level->id }}">
                        {{ $level->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- SUBMIT -->
        <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
            Create Student
        </button>

    </form>

</div>

</body>
</html>