<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-6xl mx-auto mt-10">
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
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Students</h2>

        <a href="{{ route('admin.students.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Add Student
        </a>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- EMPTY STATE -->
    @if($students->isEmpty())
        <div class="bg-white p-6 rounded shadow text-gray-600">
            No students available.
        </div>
    @else

        @foreach($students as $level => $group)

            <!-- LEVEL HEADER -->
            <div class="mb-6">
                <h3 class="text-xl font-bold mb-3">
                    {{ $level }} Level Students
                </h3>
                <a href="{{ route('admin.students.class-list', [
                    $activeSession->id,
                    $group->first()->currentLevel()->id
                ]) }}"
                class="inline-block mb-3 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Generate Class List
                </a>
                <div class="bg-white shadow rounded overflow-hidden">

                    <table class="w-full text-left border-collapse">

                        <thead class="bg-gray-200">
                            <tr>
                                <th class="p-3 border">#</th>
                                <th class="p-3 border">Name</th>
                                <th class="p-3 border">Matric Number</th>
                                <th class="p-3 border">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($group as $student)
                                <tr class="hover:bg-gray-50">

                                    <td class="p-3 border">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="p-3 border font-semibold">
                                        {{ $student->name }}
                                    </td>

                                    <td class="p-3 border text-gray-600">
                                        {{ $student->matric_number }}
                                    </td>

                                    <td class="p-3 border space-x-3">




                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div>
            </div>

        @endforeach

    @endif

</div>

</body>
</html>