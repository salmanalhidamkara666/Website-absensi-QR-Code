 <?php $__env->startSection('page', 'Dashboard Pembina'); ?> <?php $__env->startSection('content'); ?><div class="content-header mb-4">
    <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard Pembina</h1>
    <p>Kelola ekstrakurikuler dan sesi absensi Anda</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4 col-md-6">
        <div class="stat primary">
            <i class="bi bi-stars"></i>
            <div class="stat-content">
                <div class="stat-label">Ekstrakurikuler Dibina</div>
                <div class="stat-value"><?php echo e($ekskul->count()); ?></div>
                <div class="stat-desc">Program usaha</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="stat success">
            <i class="bi bi-clock-history"></i>
            <div class="stat-content">
                <div class="stat-label">Sesi Aktif</div>
                <div class="stat-value"><?php echo e($sesi->count()); ?></div>
                <div class="stat-desc">Sesi tersedia</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="stat warning">
            <i class="bi bi-file-earmark-check"></i>
            <div class="stat-content">
                <div class="stat-label">Pengajuan Izin</div>
                <div class="stat-value"><?php echo e($pengajuan->count()); ?></div>
                <div class="stat-desc">Menunggu persetujuan</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="card card-soft overflow-hidden">
            <div class="p-4" style="border-bottom: 1px solid var(--border);">
                <h5 style="margin: 0; font-weight: 600;"><i class="bi bi-stars me-2"></i>Ekstrakurikuler yang Anda Bina</h5>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr style="background: #f9fafb;">
                            <th><i class="bi bi-stars me-2"></i>Nama Ekstrakurikuler</th>
                            <th><i class="bi bi-people me-2"></i>Jumlah Siswa</th>
                            <th><i class="bi bi-geo-alt me-2"></i>Lokasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $ekskul; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr style="transition: all .2s ease;">
                            <td><strong><?php echo e($e->nama); ?></strong></td>
                            <td><span class="badge-soft success"><?php echo e($e->siswa_count); ?> siswa</span></td>
                            <td><?php echo e($e->lokasi); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 40px; color: var(--text-light);">
                                <i class="bi bi-inbox" style="font-size: 40px; opacity: 0.5; display: block; margin-bottom: 12px;"></i>
                                <p style="margin: 0;">Belum ada ekstrakurikuler</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\web-e-absensi-qr\resources\views/dashboard/pembina.blade.php ENDPATH**/ ?>