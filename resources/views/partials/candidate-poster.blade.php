<article class="finalist-card" data-tone="{{ $loop->index % 3 }}" style="--i: {{ $loop->index }}">
    <div class="finalist-art">
        @if($candidate->foto)
            <img class="finalist-photo" src="{{ asset('storage/' . $candidate->foto) }}" alt="Foto {{ $candidate->nama }}" loading="lazy">
        @else
            <div class="finalist-photo finalist-photo-empty" aria-label="Foto kandidat belum tersedia">👤</div>
        @endif
        <div class="finalist-shade"></div>
        <span class="finalist-number">{{ str_pad($candidate->nomor_urut, 2, '0', STR_PAD_LEFT) }}</span>
        <div class="finalist-copy">
            <span class="finalist-kicker">FINALIS KETUA OSIS</span>
            <h3>{{ $candidate->nama }}</h3>
            <p>{{ $candidate->kelas ?: 'Calon Ketua OSIS' }}</p>
        </div>
    </div>

    <details class="finalist-details">
        <summary>
            <span>Lihat visi &amp; misi</span>
            <span class="details-indicator" aria-hidden="true">+</span>
        </summary>
        <div class="finalist-program">
            <h4>Visi</h4>
            <p>{{ $candidate->visi }}</p>
            <h4>Misi</h4>
            <p class="preserve">{{ $candidate->misi }}</p>
        </div>
    </details>

    @if(!empty($voteAction))
        <form
            class="finalist-vote-form"
            method="post"
            action="{{ $voteAction }}"
            data-candidate-number="{{ $candidate->nomor_urut }}"
            data-candidate-name="{{ $candidate->nama }}"
        >
            @csrf
            <input type="hidden" name="confirm" value="1">
            <button type="submit" class="btn finalist-vote-button">Pilih Calon Ini <span aria-hidden="true">→</span></button>
        </form>
    @endif
</article>
