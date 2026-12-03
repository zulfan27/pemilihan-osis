<?php $__env->startSection('title', 'Data Kandidat'); ?>
<?php $__env->startSection('content'); ?>
<div class="heading">
    <h1>Data Kandidat</h1>
    <a class="btn" href="<?php echo e(route('admin.kandidat.create')); ?>">+ Tambah kandidat</a>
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
        <?php $__empty_1 = true; $__currentLoopData = $candidates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="cand-row" style="--i: <?php echo e($loop->index); ?>">
                <td><span class="pill wait"><?php echo e($c->nomor_urut); ?></span></td>
                <td>
                    <div class="cand-cell">
                        <?php if($c->foto): ?>
                            <img src="<?php echo e(asset('storage/' . $c->foto)); ?>" alt="Foto <?php echo e($c->nama); ?>" class="cand-thumb">
                        <?php else: ?>
                            <div class="cand-thumb cand-thumb-empty">👤</div>
                        <?php endif; ?>
                        <b class="cand-table-name"><?php echo e($c->nama); ?></b>
                    </div>
                </td>
                <td><?php echo e($c->kelas); ?></td>
                <td><?php echo e($c->votes_count); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.kandidat.edit', $c)); ?>">Edit</a>
                    <form class="inline" method="post" action="<?php echo e(route('admin.kandidat.destroy', $c)); ?>" onsubmit="return confirm('Hapus kandidat?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="danger link">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5">Belum ada kandidat.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\evoting-osis\resources\views\admin\candidates.blade.php ENDPATH**/ ?>