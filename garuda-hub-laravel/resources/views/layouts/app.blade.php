<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'Garuda-Hub') - Garuda-Hub</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<script src="{{ asset('js/app.js') }}" defer></script>
<body> <!-- NIM: 252410102075 - Muhammad Raditya Wafi Putra -->
<header><div class="in">
    <a class="brand" href="{{ route('home') }}">Garuda-Hub</a>
    <a href="{{ route('home') }}">Proyek</a>
    @auth
        @if (auth()->user()->isClient() && Route::has('projects.create'))
            <a href="{{ route('projects.create') }}">Pasang Proyek</a>
        @endif
        @if (! auth()->user()->isAdmin() && Route::has('dashboard'))
            <a href="{{ route('dashboard') }}">Dasbor</a>
        @endif
        @if (auth()->user()->isAdmin() && Route::has('admin.index'))
            <a href="{{ route('admin.index') }}">Admin</a>
        @endif
        <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        <form class="inline" method="post" action="{{ route('logout') }}">
            @csrf
            <button class="sm sec" type="submit">Keluar</button>
        </form>
    @else
        @if (Route::has('login')) <a href="{{ route('login') }}">Masuk</a> @endif
        @if (Route::has('register')) <a href="{{ route('register') }}">Daftar</a> @endif
    @endauth
</div></header>
<main>
    @if (session('success')) <div class="flash ok">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="flash err">{{ session('error') }}</div> @endif
    @if ($errors->any())
        <div class="flash err">
            <ul class="errors">
                @foreach ($errors->all() as $msg) <li>{{ $msg }}</li> @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
<footer>Garuda-Hub - aplikasi pembelajaran. Hanya data dummy; jangan dipasang di server publik.</footer>
</body>
</html>