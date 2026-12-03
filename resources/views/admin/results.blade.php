@extends('layouts.app')
@section('title', 'Hasil Pemilihan')
@section('content')
<div class="heading results-heading">
    <div>
        <div class="eyebrow">HASIL RESMI</div>
        <h1>Diagram Hasil Pemilihan</h1>
        <p class="muted">Pemilihan telah ditutup. Berikut rekap suara setiap kandidat.</p>
    </div>
    <span class="election-badge is-closed"><i></i>Hasil akhir</span>
</div>

<div class="stats results-stats">
    <div class="stat"><span>Total suara masuk</span><strong>{{ $total }}</strong><small>Suara sah tercatat</small></div>
    <div class="stat"><span>Total pemilih</span><strong>{{ $totalVoters }}</strong><small>Siswa terdaftar</small></div>
    <div class="stat"><span>Partisipasi</span><strong>{{ $totalVoters ? round($total / $totalVoters * 100, 1) : 0 }}%</strong><small>Dari seluruh pemilih</small></div>
    <div class="stat"><span>Jumlah kandidat</span><strong>{{ $results->count() }}</strong><small>Calon Ketua OSIS</small></div>
</div>

<section class="card results-chart-card">
    <div class="results-card-heading">
        <div>
            <h2>Perolehan suara kandidat</h2>
            <p class="muted">Tinggi batang menunjukkan persentase suara dari total suara masuk.</p>
        </div>
        <span class="results-total">{{ $total }} <small>suara</small></span>
    </div>

    @if($results->isNotEmpty())
        <div class="results-chart-layout">
            <div class="results-axis" aria-hidden="true">
                <span>100%</span>
                <span>75%</span>
                <span>50%</span>
                <span>25%</span>
                <span>0%</span>
            </div>
            <div class="results-chart">
                @foreach($results as $candidate)
                    @php($percentage = $total ? round($candidate->votes_count / $total * 100, 1) : 0)
                    <article class="results-column" data-tone="{{ $loop->index % 5 }}" style="--vote-share: {{ $percentage }}%">
                        <div class="results-plot">
                            <span class="results-bar-label">{{ $candidate->votes_count }} <small>suara</small></span>
                            <div class="results-bar" style="height: {{ $percentage }}%"></div>
                        </div>
                        <div class="results-candidate-label">
                            <span class="results-candidate-number">No. {{ $candidate->nomor_urut }}</span>
                            <strong>{{ $candidate->nama }}</strong>
                            <span class="results-percentage">{{ $percentage }}%</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    @else
        <div class="results-empty">
            <span>▥</span>
            <h3>Belum ada kandidat</h3>
            <p>Data hasil akan tampil setelah kandidat dan suara tersedia.</p>
        </div>
    @endif
</section>

@if($winner)
    <section class="winner-card">
        <span class="winner-trophy" aria-hidden="true">🏆</span>
        <div>
            <span class="winner-eyebrow">PEMENANG PEMILIHAN</span>
            <h2>{{ $winner->nama }}</h2>
            <p>Calon nomor {{ $winner->nomor_urut }} · {{ $winner->votes_count }} suara</p>
        </div>
    </section>
@elseif($isTie)
    <section class="tie-card">
        <strong>Hasil seri</strong>
        <p>Ada lebih dari satu kandidat dengan perolehan suara tertinggi yang sama.</p>
    </section>
@elseif($total === 0)
    <section class="tie-card">
        <strong>Belum ada suara masuk</strong>
        <p>Belum ada pemenang yang dapat ditentukan.</p>
    </section>
@endif
@endsection
