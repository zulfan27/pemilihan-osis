
<?php $__env->startSection('title', 'Dashboard Admin'); ?>
<?php $__env->startSection('content'); ?>
<div class="admin-dashboard">
    <div class="heading dashboard-heading">
        <div>
            <div class="eyebrow">PANEL ADMINISTRATOR</div>
            <h1>Dashboard Pemilihan</h1>
            <p class="muted">Ringkasan dan pengaturan pemilihan Ketua OSIS.</p>
        </div>
        <span class="election-badge <?php echo e($setting->status_pemilihan === 'dibuka' ? 'is-open' : 'is-closed'); ?>">
            <i></i><?php echo e($setting->status_pemilihan === 'dibuka' ? 'Pemilihan dibuka' : 'Pemilihan ditutup'); ?>

        </span>
    </div>

    <div class="stats dashboard-stats">
        <div class="stat"><span>Total pemilih</span><strong><?php echo e($total); ?></strong><small>Siswa terdaftar</small></div>
        <div class="stat"><span>Sudah memilih</span><strong><?php echo e($sudah); ?></strong><small>Suara telah masuk</small></div>
        <div class="stat"><span>Belum memilih</span><strong><?php echo e($total - $sudah); ?></strong><small>Masih memiliki hak pilih</small></div>
        <div class="stat"><span>Partisipasi</span><strong><?php echo e($total ? round($sudah / $total * 100, 1) : 0); ?>%</strong><small><?php echo e($candidateCount); ?> kandidat terdaftar</small></div>
    </div>

    <div class="grid two dashboard-panels">
        <section class="card election-control">
            <div class="panel-heading">
                <div>
                    <span class="panel-icon">◉</span>
                    <h2>Kontrol pemilihan</h2>
                </div>
                <span class="election-badge <?php echo e($setting->status_pemilihan === 'dibuka' ? 'is-open' : 'is-closed'); ?>">
                    <?php echo e(strtoupper($setting->status_pemilihan)); ?>

                </span>
            </div>
            <p class="muted">Atur apakah siswa sudah dapat masuk ke bilik suara.</p>
            <form method="post" action="<?php echo e(route('admin.settings')); ?>" class="election-form">
                <?php echo csrf_field(); ?>
                <label for="status-pemilihan">Status pemilihan</label>
                <select id="status-pemilihan" name="status_pemilihan" required>
                    <option value="dibuka" <?php if($setting->status_pemilihan === 'dibuka'): echo 'selected'; endif; ?>>Dibuka — siswa dapat memilih</option>
                    <option value="ditutup" <?php if($setting->status_pemilihan === 'ditutup'): echo 'selected'; endif; ?>>Ditutup — suara tidak dapat dikirim</option>
                </select>
                <button class="btn btn-lg" type="submit">Simpan status pemilihan</button>
            </form>
            <p class="control-hint">Status saat ini tersimpan: <strong><?php echo e($setting->status_pemilihan === 'dibuka' ? 'Dibuka' : 'Ditutup'); ?></strong></p>
        </section>

        <section class="card admin-shortcuts">
            <div class="panel-heading">
                <div>
                    <span class="panel-icon">✦</span>
                    <h2>Kelola pemilihan</h2>
                </div>
            </div>
            <a href="<?php echo e(route('admin.kandidat.index')); ?>" class="shortcut-link">
                <span class="shortcut-icon">01</span>
                <span><strong>Data kandidat</strong><small>Tambah foto, visi, dan misi kandidat</small></span>
                <b>→</b>
            </a>
            <a href="<?php echo e(route('admin.voters')); ?>" class="shortcut-link">
                <span class="shortcut-icon">02</span>
                <span><strong>Data pemilih</strong><small>Kelola siswa dan token akses</small></span>
                <b>→</b>
            </a>
            <a href="<?php echo e(route('admin.results')); ?>" class="shortcut-link">
                <span class="shortcut-icon">03</span>
                <span><strong>Hasil pemilihan</strong><small>Lihat hasil setelah pemilihan ditutup</small></span>
                <b>→</b>
            </a>
        </section>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\evoting-osis\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>