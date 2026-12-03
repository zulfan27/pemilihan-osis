
<?php $__env->startSection('title', 'Hasil Pemilihan'); ?>
<?php $__env->startSection('content'); ?>
<div class="heading results-heading">
    <div>
        <div class="eyebrow">HASIL RESMI</div>
        <h1>Diagram Hasil Pemilihan</h1>
        <p class="muted">Pemilihan telah ditutup. Berikut rekap suara setiap kandidat.</p>
    </div>
    <span class="election-badge is-closed"><i></i>Hasil akhir</span>
</div>

<div class="stats results-stats">
    <div class="stat"><span>Total suara masuk</span><strong><?php echo e($total); ?></strong><small>Suara sah tercatat</small></div>
    <div class="stat"><span>Total pemilih</span><strong><?php echo e($totalVoters); ?></strong><small>Siswa terdaftar</small></div>
    <div class="stat"><span>Partisipasi</span><strong><?php echo e($totalVoters ? round($total / $totalVoters * 100, 1) : 0); ?>%</strong><small>Dari seluruh pemilih</small></div>
    <div class="stat"><span>Jumlah kandidat</span><strong><?php echo e($results->count()); ?></strong><small>Calon Ketua OSIS</small></div>
</div>

<section class="card results-chart-card">
    <div class="results-card-heading">
        <div>
            <h2>Perolehan suara kandidat</h2>
            <p class="muted">Tinggi batang menunjukkan persentase suara dari total suara masuk.</p>
        </div>
        <span class="results-total"><?php echo e($total); ?> <small>suara</small></span>
    </div>

    <?php if($results->isNotEmpty()): ?>
        <div class="results-chart-layout">
            <div class="results-axis" aria-hidden="true">
                <span>100%</span>
                <span>75%</span>
                <span>50%</span>
                <span>25%</span>
                <span>0%</span>
            </div>
            <div class="results-chart">
                <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $candidate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php ($percentage = $total ? round($candidate->votes_count / $total * 100, 1) : 0); ?>
                    <article class="results-column" data-tone="<?php echo e($loop->index % 5); ?>" style="--vote-share: <?php echo e($percentage); ?>%">
                        <div class="results-plot">
                            <span class="results-bar-label"><?php echo e($candidate->votes_count); ?> <small>suara</small></span>
                            <div class="results-bar" style="height: <?php echo e($percentage); ?>%"></div>
                        </div>
                        <div class="results-candidate-label">
                            <span class="results-candidate-number">No. <?php echo e($candidate->nomor_urut); ?></span>
                            <strong><?php echo e($candidate->nama); ?></strong>
                            <span class="results-percentage"><?php echo e($percentage); ?>%</span>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php else: ?>
        <div class="results-empty">
            <span>▥</span>
            <h3>Belum ada kandidat</h3>
            <p>Data hasil akan tampil setelah kandidat dan suara tersedia.</p>
        </div>
    <?php endif; ?>
</section>

<?php if($winner): ?>
    <section class="winner-card">
        <span class="winner-trophy" aria-hidden="true">🏆</span>
        <div>
            <span class="winner-eyebrow">PEMENANG PEMILIHAN</span>
            <h2><?php echo e($winner->nama); ?></h2>
            <p>Calon nomor <?php echo e($winner->nomor_urut); ?> · <?php echo e($winner->votes_count); ?> suara</p>
        </div>
    </section>
<?php elseif($isTie): ?>
    <section class="tie-card">
        <strong>Hasil seri</strong>
        <p>Ada lebih dari satu kandidat dengan perolehan suara tertinggi yang sama.</p>
    </section>
<?php elseif($total === 0): ?>
    <section class="tie-card">
        <strong>Belum ada suara masuk</strong>
        <p>Belum ada pemenang yang dapat ditentukan.</p>
    </section>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\evoting-osis\resources\views\admin\results.blade.php ENDPATH**/ ?>