<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            width: 70px;
            height: 70px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
        }

        .subtitle {
            font-size: 14px;
            margin-top: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 8px;
        }

        th {
            background: #e5e5e5;
        }

        .footer {
            margin-top: 35px;
        }
    </style>
</head>
<body>

<div class="header">
    <img src="{{ public_path('images/app-logo.png') }}" class="logo">

    <div class="title">HANOVER INSTITUTE</div>
    <div class="subtitle">{{ $level->name }} Official Class List</div>
</div>

<table>
    <thead>
        <tr>
            <th>S/N</th>
            <th>Matric Number</th>
            <th>Student Name</th>
            <th>Signature</th>
        </tr>
    </thead>

    <tbody>
        @foreach($students as $student)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $student->matric_number }}</td>
                <td>{{ strtoupper($student->name) }}</td>
                <td></td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    Generated on: {{ now()->format('d M Y') }}
</div>

</body>
</html>