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

    @can('update', $project)
        <a class="btn sm sec" href="{{ route('projects.edit', $project) }}">Ubah proyek</a>
    @endcan
    @can('delete', $project)
        <form class="inline" method="post" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Hapus proyek beserta penawarannya?')">
            @csrf
            @method('DELETE')
            <button class="sm danger" type="submit">Hapus proyek</button>
        </form>
    @endcan
</div>

<div class="card">
    <h2>Penawaran ({{ $bids->count() }})</h2>
    @if ($bids->isEmpty())
        <p>Belum ada penawaran.</p>
    @else
        <table>
            <tr><th>Developer</th><th>Harga</th><th>Durasi</th><th>Proposal</th><th></th></tr>
            @foreach ($bids as $bid)
                @php $isWinner = $bid->id === $project->winner_bid_id; @endphp
                <tr class="{{ $isWinner ? 'winner' : '' }}">
                    <td>{{ $bid->developer->name }} @if ($isWinner)<span class="badge win">Pemenang</span>@endif</td>
                    <td>Rp {{ number_format($bid->price, 0, ',', '.') }}</td>
                    <td>{{ $bid->duration_days }} hari</td>
                    <td>{!! nl2br(e($bid->proposal)) !!}</td>
                    <td>
                        @can('pickWinner', $project)
                            <form method="post" action="{{ route('bids.pick', $project) }}" onsubmit="return confirm('Pilih penawaran ini sebagai pemenang?')">
                                @csrf
                                <input type="hidden" name="bid_id" value="{{ $bid->id }}">
                                <button class="sm">Pilih pemenang</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @endforeach
        </table>
    @endif
</div>

@auth
    @if (auth()->user()->isDeveloper())
        <div class="card">
            @if (! $project->isOpen())
                <p class="muted">Lelang sudah ditutup; penawaran tidak dapat diajukan.</p>
            @elseif ($bids->contains('developer_id', auth()->id()))
                <p class="muted">Anda sudah mengajukan penawaran pada proyek ini.</p>
            @else
                <h2>Ajukan Penawaran</h2>
                <form method="post" action="{{ route('bids.store', $project) }}">
                    @csrf
                    <div class="row">
                        <div><label>Harga (Rp)</label><input type="number" name="price" min="1" required value="{{ old('price') }}"></div>
                        <div><label>Durasi (hari)</label><input type="number" name="duration_days" min="1" required value="{{ old('duration_days') }}"></div>
                    </div>
                    <label>Proposal</label>
                    <textarea name="proposal" maxlength="5000" required>{{ old('proposal') }}</textarea>
                    <p><button>Kirim penawaran</button></p>
                </form>
            @endif
        </div>
    @endif
@else
    @if ($project->isOpen())
        <div class="card"><p><a href="{{ route('login') }}">Masuk</a> sebagai developer untuk mengajukan penawaran.</p></div>
    @endif
@endauth
@endsection