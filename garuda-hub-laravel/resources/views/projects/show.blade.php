@extends('layouts.app')
@section('title', $project->title)

@section('content')
<div class="card">
    <h1>
        {{ $project->title }}
        <span class="badge {{ $project->status === 'open' ? 'open' : 'closed' }}">{{ $project->status === 'open' ? 'terbuka' : 'ditutup' }}</span>
    </h1>
    <p class="muted">
        Kategori: {{ $project->category }} | Klien: {{ $project->client->name }} |
        Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} - Rp {{ number_format($project->budget_max, 0, ',', '.') }} |
        Batas lelang: {{ $project->bidding_deadline->format('Y-m-d') }}
    </p>
    <p>{!! nl2br(e($project->description)) !!}</p>
</div>

<div class="card">
    <h2>Penawaran ({{ $bids->count() }})</h2>
    @if ($bids->isEmpty())
        <p>Belum ada penawaran.</p>
    @else
        <table>
            <tr><th>Developer</th><th>Harga</th><th>Durasi</th><th>Proposal</th></tr>
            @foreach ($bids as $bid)
                @php $isWinner = $bid->id === $project->winner_bid_id; @endphp
                <tr class="{{ $isWinner ? 'winner' : '' }}">
                    <td>{{ $bid->developer->name }} @if ($isWinner)<span class="badge win">Pemenang</span>@endif</td>
                    <td>Rp {{ number_format($bid->price, 0, ',', '.') }}</td>
                    <td>{{ $bid->duration_days }} hari</td>
                    <td>{!! nl2br(e($bid->proposal)) !!}</td>
                </tr>
            @endforeach
        </table>
    @endif
</div>
@endsection