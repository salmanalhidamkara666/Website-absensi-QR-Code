 <?php $__env->startSection('page','Dashboard Wali'); ?> <?php $__env->startSection('content'); ?><div class="content-header mb-4">
    <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard Wali</h1>
    <p>Pantau riwayat absensi dan izin/sakit anak</p>
</div>

<?php if($anak): ?>
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="stat primary">
            <i class="bi bi-person-circle"></i>
            <div class="stat-content">
                <div class="stat-label">Nama Anak</div>
                <div class="stat-value"><?php echo e($anak->nama); ?></div>
                <div class="stat-desc">NIS <?php echo e($anak->nis); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat success">
            <i class="bi bi-building"></i>
            <div class="stat-content">
                <div class="stat-label">Kelas</div>
                <div class="stat-value"><?php echo e($anak->kelas->nama_kelas ?? 'N/A'); ?></div>
                <div class="stat-desc">Tingkat <?php echo e($anak->kelas->tingkat ?? '-'); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat info">
            <i class="bi bi-stars"></i>
            <div class="stat-content">
                <div class="stat-label">Ekstrakurikuler</div>
                <div class="stat-value"><?php echo e($anak->anggota()->where('status','aktif')->count() ?? 0); ?></div>
                <div class="stat-desc">Terdaftar aktif</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <a href="<?php echo e(route('izin.index')); ?>" class="stat" style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); color: #fff; text-decoration: none; cursor: pointer;">
            <i class="bi bi-file-earmark-text" style="color: rgba(255,255,255,.9);"></i>
            <div class="stat-content">
                <div class="stat-label">Izin/Sakit</div>
                <div class="stat-value" style="color: #fff;">Ajukan</div>
                <div class="stat-desc" style="color: rgba(255,255,255,.8);">Kelola izin</div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="card card-soft p-4">
            <h5><i class="bi bi-clock-history"></i>Riwayat Absensi <?php echo e($anak->nama); ?></h5>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr style="background: #f9fafb;">
                            <th><i class="bi bi-calendar me-2"></i>Tanggal</th>
                            <th><i class="bi bi-stars me-2"></i>Ekstrakurikuler</th>
                            <th><i class="bi bi-flag me-2"></i>Status</th>
                            <th><i class="bi bi-clock me-2"></i>Jam Masuk</th>
                            <th><i class="bi bi-clock me-2"></i>Jam Keluar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr style="transition: all .2s ease;">
                            <td><strong><?php echo e($r->sesi->tanggal->format('d M Y')); ?></strong></td>
                            <td><?php echo e($r->sesi->ekstrakurikuler->nama); ?></td>
                            <td>
                                <span class="badge-soft" style="background: <?php if($r->status === 'hadir'): ?> #d1fae5 <?php elseif($r->status === 'terlambat'): ?> #fed7aa <?php elseif($r->status === 'izin' || $r->status === 'sakit'): ?> #dbeafe <?php else: ?> #fee2e2 <?php endif; ?>; color: <?php if($r->status === 'hadir'): ?> #065f46 <?php elseif($r->status === 'terlambat'): ?> #92400e <?php elseif($r->status === 'izin' || $r->status === 'sakit'): ?> #0c4a6e <?php else: ?> #7f1d1d <?php endif; ?>;">
                                    <?php echo e(ucfirst($r->status)); ?>

                                </span>
                            </td>
                            <td><?php echo e($r->waktu_masuk?->format('H:i') ?? '-'); ?></td>
                            <td><?php echo e($r->waktu_keluar?->format('H:i') ?? '-'); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-light);">
                                <i class="bi bi-inbox" style="font-size: 40px; opacity: 0.5; display: block; margin-bottom: 12px;"></i>
                                <p style="margin: 0;">Belum ada riwayat absensi</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="card card-soft p-4">
    <div style="text-align: center; padding: 40px; color: var(--text-light);">
        <i class="bi bi-person-exclamation" style="font-size: 48px; opacity: 0.5; display: block; margin-bottom: 16px;"></i>
        <p style="font-size: 16px;">Data anak belum terhubung dengan akun Anda</p>
        <p style="font-size: 14px;">Hubungi administrator untuk menghubungkan data anak ke akun Anda</p>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\web-e-absensi-qr\resources\views/dashboard/wali.blade.php ENDPATH**/ ?>