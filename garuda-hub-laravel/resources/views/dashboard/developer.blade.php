@extends('layouts.app')
@section('title', 'Dasbor')

@section('content')
<div class="card"><h1>Penawaran Saya</h1></div>

@forelse ($bids as $bid)
    <div class="card">
        <h2>
            <a href="{{ route('projects.show', $bid->project) }}">{{ $bid->project->title }}</a>
            <span class="badge {{ $bid->project->status === 'open' ? 'open' : 'closed' }}">{{ $bid->project->status === 'open' ? 'terbuka' : 'ditutup' }}</span>
            @if ($bid->isWinner()) <span class="badge win">Pemenang</span> @endif
        </h2>
        <p class="muted">
            Klien: {{ $bid->project->client->name }} |
            Harga: Rp {{ number_format($bid->price, 0, ',', '.') }} | Durasi: {{ $bid->duration_days }} hari |
            Batas: {{ $bid->project->bidding_deadline->format('Y-m-d') }}
        </p>
    </div>
@empty
    <div class="card"><p>Anda belum mengajukan penawaran.</p></div>
@endforelse
@endsection