@extends('layouts.app')
@section('title', 'Dasbor')

@section('content')
<div class="card">
    <h1>Proyek Saya</h1>
    <p><a href="{{ route('projects.create') }}">Pasang proyek baru</a></p>
</div>

@forelse ($projects as $project)
    <div class="card">
        <h2>
            <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
            <span class="badge {{ $project->status === 'open' ? 'open' : 'closed' }}">{{ $project->status === 'open' ? 'terbuka' : 'ditutup' }}</span>
        </h2>
        <p class="muted">
            Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} - Rp {{ number_format($project->budget_max, 0, ',', '.') }} |
            Batas: {{ $project->bidding_deadline->format('Y-m-d') }} | {{ $project->bids_count }} penawaran
        </p>
        @can('update', $project)
            <a class="btn sm sec" href="{{ route('projects.edit', $project) }}">Ubah</a>
        @endcan
    </div>
@empty
    <div class="card"><p>Anda belum memasang proyek.</p></div>
@endforelse
@endsection