@extends('layouts.app')
@section('title', 'Data Kandidat')
@section('content')
<div class="heading">
    <h1>Data Kandidat</h1>
    <a class="btn" href="{{ route('admin.kandidat.create') }}">+ Tambah kandidat</a>
</div>

<div class="card tablewrap">
    <table>
        <tr>
            <th>No.</th>
            <th>Kandidat</th>
            <th>Kelas</th>
            <th>Suara</th>
            <th>Aksi</th>
        </tr>
        @forelse($candidates as $c)
            <tr class="cand-row" style="--i: {{ $loop->index }}">
                <td><span class="pill wait">{{ $c->nomor_urut }}</span></td>
                <td>
                    <div class="cand-cell">
                        @if($c->foto)
                            <img src="{{ asset('storage/' . $c->foto) }}" alt="Foto {{ $c->nama }}" class="cand-thumb">
                        @else
                            <div class="cand-thumb cand-thumb-empty">👤</div>
                        @endif
                        <b class="cand-table-name">{{ $c->nama }}</b>
                    </div>
                </td>
                <td>{{ $c->kelas }}</td>
                <td>{{ $c->votes_count }}</td>
                <td>
                    <a href="{{ route('admin.kandidat.edit', $c) }}">Edit</a>
                    <form class="inline" method="post" action="{{ route('admin.kandidat.destroy', $c) }}" onsubmit="return confirm('Hapus kandidat?')">
                        @csrf
                        @method('DELETE')
                        <button class="danger link">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Belum ada kandidat.</td>
            </tr>
        @endforelse
    </table>
</div>
@endsection
