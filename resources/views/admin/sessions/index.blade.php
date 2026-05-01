<!DOCTYPE html>
<html>
<head>
    <title>Academic Sessions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&family=merriweather:400,700,900" rel="stylesheet" />
</head>

<body class="bg-gray-100">

<div class="max-w-5xl mx-auto mt-10">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Academic Sessions</h2>

        <a href="{{ route('admin.sessions.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Create New Session
        </a>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- EMPTY STATE -->
    @if($sessions->isEmpty())
        <div class="bg-white p-6 rounded shadow text-gray-600">
            No academic sessions available.
        </div>
    @endif

    <!-- SESSION LIST -->
    @foreach($sessions as $session)
        <div class="p-4 mb-4 border rounded shadow-sm bg-white">

            <!-- TOP ROW -->
            <div class="flex justify-between items-center mb-2">
                <p class="text-lg font-semibold">{{ $session->name }}</p>

                <span class="px-3 py-1 text-sm rounded 
                    {{ $session->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-700' }}">
                    {{ $session->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

            <!-- SEMESTER COUNT -->
            <p class="text-sm text-gray-600 mb-2">
                Semesters: {{ $session->semesters->count() }}
            </p>

            <!-- SEMESTERS -->
            <div class="text-sm text-gray-500 mb-3">
                @foreach($session->semesters as $semester)
                    <span class="inline-block mr-2 px-2 py-1 border rounded">
                        {{ ucfirst($semester->name) }}
                    </span>
                @endforeach
            </div>

            <!-- ACTIONS (prepare for future control) -->
            <div class="flex gap-4 text-sm">

                <a href="#"
                   class="text-blue-600 hover:underline">
                    View
                </a>

                <a href="#"
                   class="text-yellow-600 hover:underline">
                    Edit
                </a>

                <form method="POST" action="#" onsubmit="return confirm('Delete this session?')">
                    @csrf
                    @method('DELETE')

                    <button class="text-red-600 hover:underline">
                        Delete
                    </button>
                </form>

            </div>

        </div>
    @endforeach

</div>

</body>
</html>