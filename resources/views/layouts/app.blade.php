<!DOCTYPE html>
<html>

<head>
    <title>Laravel CRUD App</title>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial;
            margin: 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
        }

        th {
            background-color: #f0f0f0;
        }

        a,
        button {
            text-decoration: none;
            padding: 5px 10px;
            margin: 2px;
            border: 1px solid #333;
            background: #ddd;
            cursor: pointer;
        }

        .btn-danger {
            background: #c00;
            color: #fff;
            border: none;
        }

        .btn-primary {
            background: #0275d8;
            color: white;
        }

        .message {
            background: #dfd;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ada;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Laravel CRUD Example (MySQL)</h1>
        <a href="{{ route('products.index') }}">Home</a> |
        <a href="{{ route('products.create') }}">Create Product</a>

        @if(session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>

</html>