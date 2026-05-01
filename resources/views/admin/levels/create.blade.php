<!DOCTYPE html>
<html>
<head>
    <title>Create Level</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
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
    <h2 class="text-2xl font-bold mb-6">Create Level</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.levels.store') }}">
        @csrf

        <input type="text" name="name"
               class="w-full border p-2 rounded mb-4"
               placeholder="e.g. 100 Level">

        <button class="bg-blue-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">
            Create Level
        </button>
    </form>
    <a href="{{ route('admin.levels.index') }}"
    class="text-blue-600 underline">
    View All Levels
    </a>

</div>

</body>
</html>