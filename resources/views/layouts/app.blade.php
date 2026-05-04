<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My App</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- You can add CSS here --}}
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        nav {
            margin-bottom: 20px;
        }

        nav a {
            margin-right: 10px;
        }
    </style>
</head>
<body>

    <nav>
        <a href="{{ route('leads.index') }}">Leads</a>
        <a href="{{ route('deals.index') }}">Deals</a>
        <a href="{{ route('activities.index') }}">Activities</a>
    </nav>

    <hr>

    {{-- THIS is where your page content goes --}}
    @yield('content')

</body>
</html>