<!DOCTYPE html>
<html>
<head>
    <title>Levels</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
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
    <h2 class="text-2xl font-bold mb-6">All Levels</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2 border">ID</th>
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($levels as $level)
                <tr>
                    <td class="p-2 border">{{ $level->id }}</td>
                    <td class="p-2 border">{{ $level->name }}</td>
                    <td class="p-2 border">

                        <form method="POST" action="{{ route('admin.levels.destroy', $level) }}">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Are you sure?')"
                                class="bg-red-600 text-white px-3 py-1 rounded">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>
    <div class="mt-6 text-center">
        <a href="{{ route('admin.levels.create') }}"
        class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Add New Level
        </a>
    </div>

</div>

</body>
</html>