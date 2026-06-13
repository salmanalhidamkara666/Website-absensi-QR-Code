 <?php $__env->startSection('page','Izin dan Sakit'); ?> <?php $__env->startSection('content'); ?><div class="content-header mb-4">
    <h1><i class="bi bi-file-earmark-check me-2"></i>Manajemen Izin & Sakit</h1>
    <p>Kelola pengajuan izin dan sakit siswa</p>
</div>

<?php if(session('role')==='siswa'): ?>
<div class="card card-soft p-4 mb-4">
    <h5 style="margin-bottom: 20px;"><i class="bi bi-plus-circle me-2"></i>Ajukan Izin/Sakit</h5>
    <form method="post" action="<?php echo e(route('izin.store')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" style="font-weight: 600;">Jenis Pengajuan</label>
                <select name="jenis" class="form-select" required>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" style="font-weight: 600;">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" style="font-weight: 600;">Bukti (Jika ada)</label>
                <input type="file" name="bukti" class="form-control">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" style="font-weight: 600; margin-top: 12px;">Keterangan</label>
            <textarea name="keterangan" class="form-control" placeholder="Jelaskan alasan izin/sakit Anda" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-circle me-2"></i>Ajukan</button>
    </form>
</div>
<?php endif; ?>

<div class="card card-soft overflow-hidden">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr style="background: #f9fafb;">
                    <th><i class="bi bi-person me-2"></i>Siswa</th>
                    <th><i class="bi bi-calendar me-2"></i>Tanggal</th>
                    <th><i class="bi bi-tag me-2"></i>Jenis</th>
                    <th><i class="bi bi-flag me-2"></i>Status</th>
                    <?php if(in_array(session('role'),['admin','pembina'])): ?>
                        <th style="text-align: center;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr style="transition: all .2s ease;">
                    <td>
                        <strong><?php echo e($i->siswa->nama); ?></strong>
                        <div style="font-size: 12px; color: var(--text-light);"><?php echo e($i->siswa->nis); ?></div>
                    </td>
                    <td><?php echo e($i->tanggal->format('d M Y')); ?></td>
                    <td>
                        <span class="badge-soft" style="background: <?php if($i->jenis === 'izin'): ?> #dbeafe <?php else: ?> #fee2e2 <?php endif; ?>; color: <?php if($i->jenis === 'izin'): ?> #0c4a6e <?php else: ?> #7f1d1d <?php endif; ?>;">
                            <?php echo e(ucfirst($i->jenis)); ?>

                        </span>
                    </td>
                    <td>
                        <span class="badge-soft" style="background: <?php if($i->status === 'menunggu'): ?> #fed7aa <?php elseif($i->status === 'disetujui'): ?> #d1fae5 <?php else: ?> #fee2e2 <?php endif; ?>; color: <?php if($i->status === 'menunggu'): ?> #92400e <?php elseif($i->status === 'disetujui'): ?> #065f46 <?php else: ?> #7f1d1d <?php endif; ?>;">
                            <?php echo e(ucfirst($i->status)); ?>

                        </span>
                    </td>
                    <?php if(in_array(session('role'),['admin','pembina']) && $i->status==='menunggu'): ?>
                    <td style="text-align: center;">
                        <form method="post" action="<?php echo e(route('izin.status',$i)); ?>" class="d-flex gap-2" style="justify-content: center; align-items: center;">
                            <?php echo csrf_field(); ?>
                            <select name="status" class="form-select form-select-sm" style="max-width: 120px; margin: 0;">
                                <option value="disetujui">Setujui</option>
                                <option value="ditolak">Tolak</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-check-circle"></i></button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-light);">
                        <i class="bi bi-inbox" style="font-size: 40px; opacity: 0.5; display: block; margin-bottom: 12px;"></i>
                        <p style="margin: 0;">Tidak ada pengajuan izin/sakit</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 20px;">
    <?php echo e($items->links()); ?>

</div><?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\web-e-absensi-qr\resources\views/izin/index.blade.php ENDPATH**/ ?>