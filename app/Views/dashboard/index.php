<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4 px-4">
    <div class="mb-5">
        <h1 class="h2 fw-bolder text-dark mb-1">Dashboard Utama</h1>
        <p class="text-muted fs-5">Selamat datang kembali, Admin. Berikut ringkasan sistem hari ini.</p>
    </div>

    <div class="row g-4 mb-5">
        <?php 
        $stats = [
            ['title' => 'Total Pengunjung', 'value' => $total_pengunjung, 'icon' => 'fa-users', 'color' => '#6366f1'],
            ['title' => 'Hari Ini', 'value' => $pengunjung_hari_ini ?? 0, 'icon' => 'fa-calendar-day', 'color' => '#22c55e'],
            ['title' => 'Departemen', 'value' => $jumlah_departemen ?? 0, 'icon' => 'fa-building', 'color' => '#06b6d4']
        ];
        foreach ($stats as $stat): ?>
        <div class="col-xl-4 col-md-6">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="icon-box" style="background: <?= $stat['color'] ?>15; color: <?= $stat['color'] ?>;">
                        <i class="fas <?= $stat['icon'] ?>"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted text-uppercase fw-bold mb-0"><?= $stat['title'] ?></h6>
                        <h2 class="fw-bold mb-0 mt-1"><?= $stat['value'] ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="action-card h-100">
                <div class="badge-custom bg-tosca mb-3">Analisis</div>
                <h4 class="fw-bold">Visualisasi Statistik</h4>
                <p class="text-muted mb-4">Pantau tren kunjungan dan kinerja departemen secara mendalam melalui modul pelaporan.</p>
                <a href="/dashboard/report" class="btn-custom bg-tosca">Lihat Grafik Statistik <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="action-card h-100">
                <div class="badge-custom bg-primary mb-3">Operasional</div>
                <h4 class="fw-bold">Manajemen Data</h4>
                <p class="text-muted mb-4">Kelola data pengunjung, tambahkan entri baru, atau ekspor laporan ke Excel dan PDF.</p>
                <a href="/pengunjung" class="btn-custom bg-primary">Kelola Data Pengunjung <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Premium UI Components */
    .stat-card {
        background: #ffffff;
        padding: 25px;
        border-radius: 20px;
        border: 1px solid #eef2f7;
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        transform: translateY(-5px);
    }
    .icon-box {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .action-card {
        background: #ffffff;
        padding: 35px;
        border-radius: 25px;
        border: 1px solid #eef2f7;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
    }
    .badge-custom {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 50px;
        color: white;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .btn-custom {
        padding: 12px 25px;
        border-radius: 12px;
        color: white;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s;
        font-weight: 600;
    }
    .btn-custom:hover { opacity: 0.9; color: white; transform: scale(1.02); }
    .bg-tosca { background-color: #20c997 !important; }
    .bg-primary { background-color: #4f46e5 !important; }
</style>

<?= $this->endSection() ?>