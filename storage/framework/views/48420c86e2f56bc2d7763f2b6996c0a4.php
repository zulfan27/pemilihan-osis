
<?php $__env->startSection('title', 'Data Pemilih'); ?>
<?php $__env->startSection('content'); ?>
<div class="heading voters-heading">
    <div>
        <div class="eyebrow">MANAJEMEN PEMILIH</div>
        <h1>Data Pemilih</h1>
        <p class="muted">Kelola profil siswa, token akses, dan status hak pilih.</p>
    </div>
    <span class="election-badge"><?php echo e($voters->count()); ?> siswa terdaftar</span>
</div>

<form class="card form compact voter-create-form" method="post" action="<?php echo e(route('admin.voters.store')); ?>">
    <?php echo csrf_field(); ?>
    <div>
        <h2>Tambah siswa</h2>
        <p class="muted">Token pemilih akan dibuat otomatis setelah data disimpan.</p>
    </div>
    <label for="new-voter-name">Nama lengkap</label>
    <input id="new-voter-name" name="nama" value="<?php echo e(old('nama')); ?>" required maxlength="100">
    <label for="new-voter-class">Kelas</label>
    <input id="new-voter-class" name="kelas" value="<?php echo e(old('kelas')); ?>" required maxlength="30">
    <label for="new-voter-rfid">UID RFID <span class="muted">(opsional)</span></label>
    <input id="new-voter-rfid" name="rfid_uid" value="<?php echo e(old('rfid_uid')); ?>" maxlength="100" placeholder="Tempel kartu atau ketik UID">
    <button class="btn" type="submit">Tambah pemilih &amp; buat token</button>
</form>

<section class="card tablewrap voter-table-card">
    <div class="table-card-heading">
        <div>
            <h2>Daftar siswa</h2>
            <p class="muted">Edit nama, kelas, atau UID RFID tanpa mengubah status suara.</p>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Token</th>
                <th>UID RFID</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $voters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($voter->nama); ?></strong></td>
                    <td><?php echo e($voter->kelas); ?></td>
                    <td><code><?php echo e($voter->token); ?></code></td>
                    <td><?php echo e($voter->rfid_uid ?: '—'); ?></td>
                    <td>
                        <span class="pill <?php echo e($voter->status_memilih ? 'done' : 'wait'); ?>">
                            <?php echo e($voter->status_memilih ? 'Sudah memilih' : 'Belum memilih'); ?>

                        </span>
                    </td>
                    <td>
                        <div class="voter-actions">
                            <a class="btn secondary voter-action-button" href="<?php echo e(route('admin.voters.edit', $voter)); ?>">Edit</a>
                            <form method="post" action="<?php echo e(route('admin.voters.token', $voter)); ?>" onsubmit="return confirm('Buat token baru untuk <?php echo e($voter->nama); ?>? Token lama tidak akan berlaku.')">
                                <?php echo csrf_field(); ?>
                                <button class="link voter-token-button" type="submit">Buat token baru</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td class="table-empty" colspan="6">Belum ada data pemilih. Tambahkan siswa melalui formulir di atas.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\evoting-osis\resources\views\admin\voters.blade.php ENDPATH**/ ?>