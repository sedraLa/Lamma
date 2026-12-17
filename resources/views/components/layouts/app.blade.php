<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Lamma') }}</title>

    <style>
        body { font-family: sans-serif; margin: 0; background: #f9f9f9; color: #1a1a1a; }
        header { background: #fff; border-bottom: 1px solid #e0e0e0; padding: 0.75rem 1.5rem; display: flex; align-items: center; justify-content: space-between; }
        header a { text-decoration: none; color: #1a1a1a; }
        header nav a { margin-left: 1rem; color: #555; }
        header nav a:hover { color: #1a1a1a; }
        .header-actions { display: flex; align-items: center; gap: 0.75rem; }
        main { max-width: 900px; margin: 2rem auto; padding: 0 1.5rem; }
    </style>
</head>
<body>

<header>
    @if (Route::has('communities.index'))
        <a href="{{ route('communities.index') }}"><strong>Lamma</strong></a>
    @else
        <strong>Lamma</strong>
    @endif

    <nav>
        @if (Route::has('communities.index'))
            <a href="{{ route('communities.index') }}">Communities</a>
        @endif
        @if (Route::has('events.index'))
            <a href="{{ route('events.index') }}">Events</a>
        @endif
        @auth
            @if (Route::has('reports.index'))
                <a href="{{ route('reports.index') }}">Reports</a>
            @endif
        @endauth
    </nav>

    <div class="header-actions">
        {{ $actions ?? '' }}

        @auth
            @if (Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none;border:none;cursor:pointer;color:#555;">Logout</button>
                </form>
            @endif
        @else
            @if (Route::has('login'))
                <a href="{{ route('login') }}">Login</a>
            @endif
        @endauth
    </div>
</header>

<main>
    {{ $slot }}
</main>

</body>
</html>
