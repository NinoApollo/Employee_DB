<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Employee Information System')</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-blue: #4f46e5;
            --bg-gradient: #f8fafc;
        }

        body, html {
            height: 100%;
            margin: 0;
            overflow: hidden; /* Prevent page-level scroll */
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-gradient);
            color: #1e293b;
        }

        .main-wrapper {
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        .content-area {
            flex-grow: 1;
            overflow: hidden; /* Content managed by child views */
            display: flex;
            flex-direction: column;
        }

        .btn-primary {
            background-color: var(--primary-blue);
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #3730a3;
        }
    </style>
</head>
<body>
    <div class="main-wrapper">
        @yield('content')
    </div>
    
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>