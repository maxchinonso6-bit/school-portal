<!DOCTYPE html>
<html>
<head>
    <title>Create Session</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&family=merriweather:400,700,900" rel="stylesheet" />
</head>

<body class="bg-gray-100">

<div class="flex items-center justify-center min-h-screen">

    <div class="w-full max-w-2xl bg-white p-8 rounded shadow">
        <!-- LOGO -->
        <div class="text-center mb-6">
            <img src="{{ asset('images/app-logo.png') }}" alt="School Logo" class="mx-auto h-20 mb-2">
            <h1 class="text-xl font-bold">HANOVER INSTITUTE</h1>
            <p class="text-gray-500 text-sm">Admin Panel</p>
        </div>

        <h2 class="text-2xl font-bold mb-6 text-center">Create Academic Session</h2>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERROR MESSAGE -->
        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- VALIDATION ERRORS -->
        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM -->
    <form method="POST" action="{{ route('admin.sessions.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-2">Session Name</label>
            <input type="text" name="name"
                value="{{ old('name') }}"
                class="w-full border p-2 rounded"
                placeholder="e.g. 2026/2027" required>
        </div>

        <div class="mb-6 flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1">
            <label>Make this active session</label>
        </div>

        <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
            Create Session
        </button>
    </form>
        <div class="text-right mb-4">
            <a href="{{ route('admin.sessions.index') }}"
            class="text-blue-600 hover:underline">
                View Academic Sessions
            </a>
        </div>
    </div>

</div>

</body>
</html>