
<?php $__env->startSection('title', 'Bilik Suara · E-Voting OSIS'); ?>
<?php $__env->startSection('content'); ?>
<section class="finalist-stage ballot-stage">
    <div class="finalist-stars"></div>
    <div class="finalist-stage-heading">
        <div>
            <span class="stage-overline">PEMILIHAN KETUA OSIS · BILIK SUARA</span>
            <h1>PEMILIHAN KETUA OSIS</h1>
            <p>Halo, <strong><?php echo e($voter->nama); ?></strong>. Kenali para kandidat, lalu pilih satu calon terbaikmu.</p>
        </div>
        <div class="ballot-reminder">
            <span class="reminder-check">✓</span>
            <span><strong>Satu siswa, satu suara</strong><small>Pilihan tidak dapat diubah setelah dikirim.</small></span>
        </div>
    </div>

    <?php if($candidates->isNotEmpty()): ?>
        <div class="finalist-toolbar">
            <div class="finalist-count"><strong><?php echo e($candidates->count()); ?></strong> kandidat bertanding</div>
            <label class="candidate-search-wrap">
                <span class="sr-only">Cari kandidat</span>
                <span aria-hidden="true">⌕</span>
                <input type="search" id="candidate-search" placeholder="Cari nama atau kelas..." autocomplete="off">
            </label>
        </div>

        <div class="finalist-grid" id="finalist-grid">
            <?php $__currentLoopData = $candidates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $candidate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('partials.candidate-poster', [
                    'candidate' => $candidate,
                    'voteAction' => route('voter.vote', $candidate),
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <p class="search-empty" id="search-empty" hidden>Tidak ada kandidat yang cocok dengan pencarianmu.</p>
    <?php else: ?>
        <div class="finalist-empty">
            <span>✦</span>
            <h2>Kandidat belum tersedia</h2>
            <p>Panitia belum menambahkan kandidat untuk pemilihan ini.</p>
        </div>
    <?php endif; ?>
</section>

<?php if($candidates->isNotEmpty()): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('candidate-search');
    const cards = Array.from(document.querySelectorAll('.finalist-card'));
    const emptyState = document.getElementById('search-empty');
    const modal = document.getElementById('vote-confirm-modal');
    const candidateNumber = document.getElementById('confirm-candidate-number');
    const candidateName = document.getElementById('confirm-candidate-name');
    const cancelButton = document.getElementById('cancel-vote');
    const confirmButton = document.getElementById('confirm-vote');
    let selectedForm = null;
    let triggerButton = null;

    search.addEventListener('input', function () {
        const query = search.value.trim().toLocaleLowerCase('id');
        let visibleCount = 0;

        cards.forEach(function (card) {
            const matches = card.textContent.toLocaleLowerCase('id').includes(query);
            card.hidden = !matches;
            if (matches) visibleCount++;
        });

        emptyState.hidden = visibleCount > 0;
    });

    document.querySelectorAll('.finalist-vote-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            selectedForm = form;
            triggerButton = form.querySelector('button[type="submit"]');
            candidateNumber.textContent = form.dataset.candidateNumber;
            candidateName.textContent = form.dataset.candidateName;
            modal.hidden = false;
            document.body.classList.add('vote-modal-open');
            cancelButton.focus();
        });
    });

    function closeModal() {
        modal.hidden = true;
        document.body.classList.remove('vote-modal-open');
        selectedForm = null;
        if (triggerButton) triggerButton.focus();
        triggerButton = null;
    }

    cancelButton.addEventListener('click', closeModal);
    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (event) {
        if (modal.hidden) return;
        if (event.key === 'Escape') {
            closeModal();
        } else if (event.key === 'Tab') {
            const focusable = [cancelButton, confirmButton];
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });
    confirmButton.addEventListener('click', function () {
        if (!selectedForm) return;
        confirmButton.disabled = true;
        confirmButton.textContent = 'Mengirim suara...';
        HTMLFormElement.prototype.submit.call(selectedForm);
    });
});
</script>
<div class="vote-confirm-modal" id="vote-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="vote-confirm-title" aria-describedby="vote-confirm-description" hidden>
    <div class="vote-confirm-card">
        <div class="vote-confirm-icon" aria-hidden="true">?</div>
        <span class="vote-confirm-eyebrow">KONFIRMASI SUARA</span>
        <h2 id="vote-confirm-title">Pastikan pilihanmu</h2>
        <p id="vote-confirm-description">Apakah kamu yakin memilih calon nomor ini?</p>
        <div class="vote-confirm-candidate">
            <span class="vote-confirm-number" id="confirm-candidate-number"></span>
            <strong id="confirm-candidate-name"></strong>
        </div>
        <p class="vote-confirm-warning">Suara yang sudah dikirim tidak dapat diubah.</p>
        <div class="vote-confirm-actions">
            <button type="button" class="btn secondary" id="cancel-vote">Kembali</button>
            <button type="button" class="btn" id="confirm-vote">Ya, saya yakin</button>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\evoting-osis\resources\views\voter\ballot.blade.php ENDPATH**/ ?>