<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Fleet Maintenance</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem auto; max-width: 1100px; padding: 0 1rem; color: #222; }
        nav { display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; border-bottom: 1px solid #ccc; padding-bottom: 1rem; }
        nav form { margin-left: auto; }
        main { padding-top: 1rem; }
        table { border-collapse: collapse; width: 100%; margin-top: 1rem; }
        th, td { border: 1px solid #ccc; padding: .55rem; text-align: left; vertical-align: top; }
        label { display: block; margin: .8rem 0 .25rem; }
        input, textarea { box-sizing: border-box; max-width: 100%; padding: .45rem; width: 28rem; }
        button { cursor: pointer; margin-top: 1rem; padding: .5rem .8rem; }
        .notice { background: #e8f5e9; padding: .75rem; }
        .errors { color: #a00; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.technicians.index') }}">Technicians</a>
        <a href="{{ route('admin.service-parts.index') }}">Service parts</a>
        <a href="{{ route('admin.vehicles.index') }}">Vehicles</a>
        <a href="{{ route('admin.maintenance-records.index') }}">Maintenance records</a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Log out</button>
        </form>
    </nav>

    <main>
        @if (session('success'))
            <p class="notice">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <ul class="errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @yield('content')
    </main>
</body>
</html>
