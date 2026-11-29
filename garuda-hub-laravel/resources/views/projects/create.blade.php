@extends('layouts.app')
@section('title', 'Pasang Proyek')

@section('content')
<div class="card">
    <h1>Pasang Proyek</h1>
    <form method="post" action="{{ route('projects.store') }}">
        @include('projects._form', ['project' => new \App\Models\Project, 'method' => 'POST', 'submit' => 'Pasang proyek'])
    </form>
</div>
@endsection