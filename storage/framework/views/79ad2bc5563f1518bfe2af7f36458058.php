<article class="finalist-card" data-tone="<?php echo e($loop->index % 3); ?>" style="--i: <?php echo e($loop->index); ?>">
    <div class="finalist-art">
        <?php if($candidate->foto): ?>
            <img class="finalist-photo" src="<?php echo e(asset('storage/' . $candidate->foto)); ?>" alt="Foto <?php echo e($candidate->nama); ?>" loading="lazy">
        <?php else: ?>
            <div class="finalist-photo finalist-photo-empty" aria-label="Foto kandidat belum tersedia">👤</div>
        <?php endif; ?>
        <div class="finalist-shade"></div>
        <span class="finalist-number"><?php echo e(str_pad($candidate->nomor_urut, 2, '0', STR_PAD_LEFT)); ?></span>
        <div class="finalist-copy">
            <span class="finalist-kicker">FINALIS KETUA OSIS</span>
            <h3><?php echo e($candidate->nama); ?></h3>
            <p><?php echo e($candidate->kelas ?: 'Calon Ketua OSIS'); ?></p>
        </div>
    </div>

    <details class="finalist-details">
        <summary>
            <span>Lihat visi &amp; misi</span>
            <span class="details-indicator" aria-hidden="true">+</span>
        </summary>
        <div class="finalist-program">
            <h4>Visi</h4>
            <p><?php echo e($candidate->visi); ?></p>
            <h4>Misi</h4>
            <p class="preserve"><?php echo e($candidate->misi); ?></p>
        </div>
    </details>

    <?php if(!empty($voteAction)): ?>
        <form
            class="finalist-vote-form"
            method="post"
            action="<?php echo e($voteAction); ?>"
            data-candidate-number="<?php echo e($candidate->nomor_urut); ?>"
            data-candidate-name="<?php echo e($candidate->nama); ?>"
        >
            <?php echo csrf_field(); ?>
            <input type="hidden" name="confirm" value="1">
            <button type="submit" class="btn finalist-vote-button">Pilih Calon Ini <span aria-hidden="true">→</span></button>
        </form>
    <?php endif; ?>
</article>
<?php /**PATH C:\xampp\htdocs\evoting-osis\resources\views\partials\candidate-poster.blade.php ENDPATH**/ ?>