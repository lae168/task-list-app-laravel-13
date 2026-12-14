<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks CRUD - Laravel 13</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 780px;
            margin: 40px auto;
            padding: 0 16px;
            line-height: 1.5;
        }

        .alert-success {
            background: #e6f7ed;
            border: 1px solid #2e7d32;
            color: #1b5e20;
            padding: 10px 14px;
            margin-bottom: 16px;
            border-radius: 4px;
        }

        .alert-error {
            background: #fdecea;
            border: 1px solid #c62828;
            color: #b71c1c;
            padding: 10px 14px;
            margin-bottom: 16px;
            border-radius: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f5f5f5;
        }

        .field {
            margin-bottom: 14px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 4px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn {
            display: inline-block;
            padding: 6px 12px;
            text-decoration: none;
            border: 1px solid #333;
            background: #fff;
            color: #111;
            cursor: pointer;
            border-radius: 4px;
        }

        .btn-primary {
            background: #1976d2;
            border-color: #1976d2;
            color: #fff;
        }

        .btn-danger {
            background: #d32f2f;
            border-color: #d32f2f;
            color: #fff;
        }

        .done {
            text-decoration: line-through;
            color: #666;
        }
    </style>
</head>

<body>
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <!-- @if ($errors->any())
        <div class="alert-error">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif -->

    @yield('content')
</body>

</html>