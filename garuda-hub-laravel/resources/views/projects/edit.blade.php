@extends('layouts.app')
@section('title', 'Ubah Proyek')

@section('content')
<div class="card">
    <h1>Ubah Proyek</h1>
    <form method="post" action="{{ route('projects.update', $project) }}">
        @include('projects._form', ['project' => $project, 'method' => 'PUT', 'submit' => 'Simpan perubahan'])
    </form>
</div>
@endsection