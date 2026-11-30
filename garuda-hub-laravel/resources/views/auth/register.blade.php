@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="card">
    <h1>Daftar</h1>
    <form method="post" action="{{ route('register') }}">
        @csrf
        <label>Nama</label>
        <input name="name" maxlength="100" required value="{{ old('name') }}">
        <label>Email</label>
        <input name="email" type="email" maxlength="100" required value="{{ old('email') }}">
        <label>Password (min. 8 karakter, huruf dan angka)</label>
        <input name="password" type="password" minlength="8" maxlength="72" required autocomplete="new-password">
        <label>Peran</label>
        <select name="role">
            <option value="client" @selected(old('role', 'client') === 'client')>Klien</option>
            <option value="developer" @selected(old('role') === 'developer')>Developer</option>
        </select>
        <p><button type="submit">Daftar</button></p>
    </form>
</div>
@endsection