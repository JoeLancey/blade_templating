<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f4f4; }
        nav { background: #0057b7; padding: 10px 20px; }
        nav a { color: white; text-decoration: none; margin-right: 15px; }
        nav a:hover { text-decoration: underline; }
        .container { max-width: 800px; margin: 30px auto; background: white; padding: 30px; border-radius: 8px; }
        h1 { color: #0057b7; }
        footer { text-align: center; padding: 15px; background: #0057b7; color: white; margin-top: 30px; }
    </style>
</head>
<body>

    @include('partials.navbar')

    <div class="container">
        <h1>Student Portal</h1>
        <p><strong>School:</strong> {{ $school }}</p>

        @yield('content')
    </div>

    <footer>
        <p>{{ $school }} &copy; 2024</p>
    </footer>

</body>
</html>