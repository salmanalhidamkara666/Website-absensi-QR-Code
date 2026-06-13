 <?php $__env->startSection('page','Data Jadwal'); ?> <?php $__env->startSection('content'); ?><div class="content-header mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-calendar2-check me-2"></i>Data Jadwal</h1>
        <p>Kelola jadwal ekstrakurikuler</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
        <i class="bi bi-plus-circle me-2"></i>Tambah Jadwal
    </button>
</div>

<div class="card card-soft p-4 mb-4">
    <form class="d-flex gap-2" method="GET">
        <input name="q" class="form-control" placeholder="Cari berdasarkan nama ekstrakurikuler..." value="<?php echo e(request('q')); ?>">
        <button class="btn btn-primary"><i class="bi bi-search me-2"></i>Cari</button>
    </form>
</div>

<div class="card card-soft overflow-hidden">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr style="background: #f9fafb;">
                    <th><i class="bi bi-stars me-2"></i>Ekstrakurikuler</th>
                    <th><i class="bi bi-calendar3 me-2"></i>Hari</th>
                    <th><i class="bi bi-clock me-2"></i>Jam</th>
                    <th><i class="bi bi-geo-alt me-2"></i>Lokasi</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr style="transition: all .2s ease;">
                    <td><strong><?php echo e($i->ekstrakurikuler->nama); ?></strong></td>
                    <td><?php echo e($i->hari); ?></td>
                    <td><?php echo e($i->jam_mulai); ?> - <?php echo e($i->jam_selesai); ?></td>
                    <td><?php echo e($i->lokasi ?? '-'); ?></td>
                    <td style="text-align: center;">
                        <form method='post' action='<?php echo e(route("jadwal.destroy",$i)); ?>' class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?');">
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
                    <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-light);">
                        <i class="bi bi-inbox" style="font-size: 40px; opacity: 0.5; display: block; margin-bottom: 12px;"></i>
                        <p style="margin: 0;">Tidak ada data jadwal</p>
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
        <form method="post" action="<?php echo e(route('jadwal.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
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
                    <label class="form-label" style="font-weight: 600;">Hari</label>
                    <select name='hari' class='form-select' required>
                        <option value=''>-- Pilih Hari --</option>
                        <?php $__currentLoopData = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option><?php echo e($h); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight: 600;">Jam Mulai</label>
                        <input type='time' name='jam_mulai' class='form-control' required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight: 600;">Jam Selesai</label>
                        <input type='time' name='jam_selesai' class='form-control' required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-weight: 600;">Lokasi</label>
                    <input name='lokasi' class='form-control' placeholder='Contoh: Ruang 101, Lapangan'>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-2"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\web-e-absensi-qr\resources\views/crud/jadwal/index.blade.php ENDPATH**/ ?>