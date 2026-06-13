 <?php $__env->startSection('page', 'Dashboard Siswa'); ?> <?php $__env->startSection('content'); ?><div class="content-header mb-4">
    <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard Siswa</h1>
    <p>Kelola data absensi dan jadwal ekstrakurikuler Anda</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="stat primary">
            <i class="bi bi-person-circle"></i>
            <div class="stat-content">
                <div class="stat-label">Nama Siswa</div>
                <div class="stat-value"><?php echo e($siswa?->nama ?? 'N/A'); ?></div>
                <div class="stat-desc"><?php echo e($siswa?->nis ?? 'NIS tidak ditemukan'); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat success">
            <i class="bi bi-building"></i>
            <div class="stat-content">
                <div class="stat-label">Kelas</div>
                <div class="stat-value"><?php echo e($siswa?->kelas?->nama_kelas ?? 'N/A'); ?></div>
                <div class="stat-desc">Tingkat <?php echo e($siswa?->kelas?->tingkat ?? '-'); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat warning">
            <i class="bi bi-calendar-check"></i>
            <div class="stat-content">
                <div class="stat-label">Ekstrakurikuler</div>
                <div class="stat-value"><?php echo e(count($jadwal) ?? 0); ?></div>
                <div class="stat-desc">Terdaftar aktif</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <a href="<?php echo e(route('qr.scan')); ?>" class="stat" style="background: linear-gradient(135deg, #1f5eff 0%, #1540cc 100%); text-decoration: none; cursor: pointer; border: none;">
            <i class="bi bi-qr-code-scan" style="color: rgba(255,255,255,.9);"></i>
            <div class="stat-content">
                <div class="stat-label">Scan QR</div>
                <div class="stat-value" style="color: #fff;">Mulai</div>
                <div class="stat-desc" style="color: rgba(255,255,255,.8);">Absen sekarang</div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card card-soft p-4">
            <h5><i class="bi bi-calendar2-event"></i>Jadwal Ekstrakurikuler</h5>
            <?php $__empty_1 = true; $__currentLoopData = $jadwal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex justify-content-between align-items-center py-3" style="border-bottom: 1px solid var(--border);">
                    <div>
                        <div style="font-weight: 700; color: var(--dark);"><?php echo e($j->ekstrakurikuler->nama); ?></div>
                        <div style="font-size: 13px; color: var(--text-light); margin-top: 4px;">
                            <i class="bi bi-calendar"></i> <?php echo e($j->hari); ?> | 
                            <i class="bi bi-clock"></i> <?php echo e($j->jam_mulai); ?> - <?php echo e($j->jam_selesai); ?>

                        </div>
                        <div style="font-size: 12px; color: #667085; margin-top: 4px;">
                            <i class="bi bi-geo-alt"></i> <?php echo e($j->lokasi ?? 'Lokasi tidak ditentukan'); ?>

                        </div>
                    </div>
                    <span class="badge bg-primary">Aktif</span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div style="text-align: center; padding: 32px; color: var(--text-light);">
                    <i class="bi bi-inbox" style="font-size: 32px; opacity: 0.5; display: block; margin-bottom: 12px;"></i>
                    <p>Belum ada jadwal ekstrakurikuler</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-soft p-4">
            <h5><i class="bi bi-clock-history"></i>Riwayat Absensi Terakhir</h5>
            <?php $__empty_1 = true; $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex justify-content-between align-items-center py-3" style="border-bottom: 1px solid var(--border);">
                    <div>
                        <div style="font-weight: 700; color: var(--dark);"><?php echo e($r->sesi->ekstrakurikuler->nama); ?></div>
                        <div style="font-size: 13px; color: var(--text-light); margin-top: 4px;">
                            <i class="bi bi-calendar"></i> <?php echo e($r->sesi->tanggal->format('d M Y')); ?>

                            <?php if($r->waktu_masuk): ?>
                                | <i class="bi bi-clock"></i> <?php echo e($r->waktu_masuk->format('H:i')); ?>

                            <?php endif; ?>
                        </div>
                    </div>
                    <span class="badge-soft" style="background: <?php if($r->status === 'hadir'): ?> #d1fae5 <?php elseif($r->status === 'terlambat'): ?> #fed7aa <?php elseif($r->status === 'izin' || $r->status === 'sakit'): ?> #dbeafe <?php else: ?> #fee2e2 <?php endif; ?>; color: <?php if($r->status === 'hadir'): ?> #065f46 <?php elseif($r->status === 'terlambat'): ?> #92400e <?php elseif($r->status === 'izin' || $r->status === 'sakit'): ?> #0c4a6e <?php else: ?> #7f1d1d <?php endif; ?>;">
                        <?php echo e(ucfirst($r->status)); ?>

                    </span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div style="text-align: center; padding: 32px; color: var(--text-light);">
                    <i class="bi bi-inbox" style="font-size: 32px; opacity: 0.5; display: block; margin-bottom: 12px;"></i>
                    <p>Belum ada riwayat absensi</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div><?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\web-e-absensi-qr\resources\views/dashboard/siswa.blade.php ENDPATH**/ ?>