<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Training Institute') }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f6f8fa;
            color: #1f2937;
            max-width: 1000px;
            margin: 28px auto;
            padding: 0 18px;
            line-height: 1.45;
        }
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            padding: 12px 18px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 22px;
        }
        nav a {
            color: #1d4ed8;
            text-decoration: none;
            font-weight: 600;
            margin-right: 14px;
        }
        nav a:hover {
            text-decoration: underline;
        }
        h1 {
            margin-top: 0;
            margin-bottom: 12px;
            font-size: 26px;
        }
        a.btn-link, button {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            padding: 7px 13px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        a.btn-link:hover, button:hover:not(:disabled) {
            background-color: #1d4ed8;
        }
        button:disabled {
            background-color: #9ca3af;
            cursor: not-allowed;
        }
        .field {
            margin: 14px 0 16px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="search"],
        textarea {
            width: 100%;
            max-width: 420px;
            padding: 9px 11px;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            color: #111827;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            border-bottom: 1px solid #e5e7eb;
            padding: 10px 12px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f1f5f9;
            font-weight: 700;
            color: #334155;
        }
        tr:last-child td {
            border-bottom: none;
        }
        .inline {
            display: inline;
        }
        .actions a {
            color: #2563eb;
            text-decoration: none;
            margin-right: 8px;
            font-weight: 600;
        }
        .actions a:hover {
            text-decoration: underline;
        }
        .actions button {
            background-color: #dc2626;
            padding: 5px 10px;
            font-size: 12px;
        }
        .actions button:hover {
            background-color: #b91c1c;
        }
        .alert-success {
            background-color: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .alert-error {
            background-color: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        #student-pagination {
            margin-top: 16px;
            display: flex;
            gap: 12px;
            align-items: center;
        }
        #student-page {
            font-weight: 600;
            font-size: 14px;
        }
    </style>
</head>
<body>
    @include('components.navbar')

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</body>
</html>