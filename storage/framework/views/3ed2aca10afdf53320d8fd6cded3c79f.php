 <?php $__env->startSection('page', 'Data Anggota Ekstrakurikuler'); ?> <?php $__env->startSection('content'); ?><div class="content-header mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-person-lines-fill me-2"></i>Data Anggota Ekstrakurikuler</h1>
        <p>Kelola keanggotaan siswa pada ekstrakurikuler</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
        <i class="bi bi-plus-circle me-2"></i>Tambah Anggota
    </button>
</div>

<div class="card card-soft p-4 mb-4">
    <form class="d-flex gap-2" method="GET">
        <input name="q" class="form-control" placeholder="Cari berdasarkan nama siswa..." value="<?php echo e(request('q')); ?>">
        <button class="btn btn-primary"><i class="bi bi-search me-2"></i>Cari</button>
    </form>
</div>

<div class="card card-soft overflow-hidden">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr style="background: #f9fafb;">
                    <th><i class="bi bi-person me-2"></i>Siswa</th>
                    <th><i class="bi bi-stars me-2"></i>Ekstrakurikuler</th>
                    <th><i class="bi bi-flag me-2"></i>Status</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr style="transition: all .2s ease;">
                    <td><?php echo e($i->siswa->nama); ?></td>
                    <td><?php echo e($i->ekstrakurikuler->nama); ?></td>
                    <td>
                        <span class="badge-soft" style="background: <?php if($i->status === 'aktif'): ?> #d1fae5 <?php else: ?> #fee2e2 <?php endif; ?>; color: <?php if($i->status === 'aktif'): ?> #065f46 <?php else: ?> #7f1d1d <?php endif; ?>;">
                            <?php echo e(ucfirst($i->status)); ?>

                        </span>
                    </td>
                    <td style="text-align: center;">
                        <form method='post' action='<?php echo e(route("anggota.destroy", $i)); ?>' class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?');">
                            <?php echo csrf_field(); ?> 
                            <?php echo method_field('delete'); ?>
                            <button class='btn btn-sm btn-outline-danger' type='submit' title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 40px; color: var(--text-light);">
                        <i class="bi bi-inbox" style="font-size: 40px; opacity: 0.5; display: block; margin-bottom: 12px;"></i>
                        <p style="margin: 0;">Tidak ada data anggota</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 20px;">
    <?php echo e($items->links()); ?>

</div>

<div class="modal fade" id="modalAdd">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="<?php echo e(route('anggota.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Anggota Ekstrakurikuler</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" style="font-weight: 600;">Siswa</label>
                    <select name='siswa_id' class='form-select' required>
                        <option value=''>-- Pilih Siswa --</option>
                        <?php $__currentLoopData = \App\Models\Siswa::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value='<?php echo e($s->id); ?>'><?php echo e($s->nama); ?> (<?php echo e($s->nis); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-weight: 600;">Ekstrakurikuler</label>
                    <select name='ekstrakurikuler_id' class='form-select' required>
                        <option value=''>-- Pilih Ekstrakurikuler --</option>
                        <?php $__currentLoopData = \App\Models\Ekstrakurikuler::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value='<?php echo e($e->id); ?>'><?php echo e($e->nama); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-weight: 600;">Status</label>
                    <select name='status' class='form-select' required>
                        <option value='aktif'>Aktif</option>
                        <option value='nonaktif'>Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-2"></i>Simpan</button>
            </div>
        </form>
    </div>
</div><?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\web-e-absensi-qr\resources\views/crud/anggota/index.blade.php ENDPATH**/ ?>