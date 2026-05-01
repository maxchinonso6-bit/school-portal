<!DOCTYPE html>
<html>
<head>
    <title>Create Course</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded shadow">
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
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Create Course</h2>

        <a href="{{ route('admin.courses.index') }}"
           class="text-blue-600 hover:underline">
            View Courses
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.courses.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-2">Course Title</label>
            <input type="text" name="title"
                   class="w-full border p-2 rounded"
                   value="{{ old('title') }}" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Course Code</label>
            <input type="text" name="code"
                   class="w-full border p-2 rounded"
                   value="{{ old('code') }}" required>
        </div>

        <div class="mb-6">
            <label class="block font-semibold mb-2">Units</label>
            <input type="number" name="units"
                   class="w-full border p-2 rounded"
                   min="1" value="{{ old('units') }}" required>
        </div>

        <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
            Create Course
        </button>

    </form>

</div>

</body>
</html>