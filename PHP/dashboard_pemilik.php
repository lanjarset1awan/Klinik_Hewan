<?php
// dashboard_pemilik.php - Dashboard Pemilik (Menggunakan OOP PemilikHewan & Hewan)
require_once 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pemilik') {
    $_SESSION['error'] = "Silakan login sebagai pemilik hewan.";
    header("Location: index.php");
    exit;
}

$pemilikId = (int)$_SESSION['id'];

// Ambil info pemilik dari DB dan instansiasi ke Class OOP PemilikHewan
$stmtP = $pdo->prepare("SELECT * FROM pemilik WHERE id = ?");
$stmtP->execute([$pemilikId]);
$dataP = $stmtP->fetch();

$pemilik = new PemilikHewan(
    (int)$dataP['id'],
    $dataP['nama'],
    $dataP['telepon'],
    $dataP['alamat']
);

// Ambil daftar hewan dari DB dan bungkus ke Objek Turunan Hewan (Kucing / Anjing)
$stmtH = $pdo->prepare("SELECT * FROM hewan WHERE pemilik_id = ? ORDER BY id ASC");
$stmtH->execute([$pemilikId]);
$rowsH = $stmtH->fetchAll();

foreach ($rowsH as $rH) {
    if ($rH['jenis'] === 'Kucing') {
        $hewan = new Kucing((int)$rH['id'], $rH['nama'], (int)$rH['umur'], $rH['jenis_bulu'] ?? '-');
    } else {
        $hewan = new Anjing((int)$rH['id'], $rH['nama'], (int)$rH['umur'], $rH['ras'] ?? '-');
    }
    // Menggunakan relasi agregasi di PemilikHewan:
    $pemilik->daftarHewan($hewan);
}

// Hitung statistik
$stmtM = $pdo->prepare("SELECT COUNT(*) FROM pemeriksaan WHERE pemilik_id = ? AND status = 'Menunggu'");
$stmtM->execute([$pemilikId]);
$totalMenunggu = $stmtM->fetchColumn();

$stmtB = $pdo->prepare("
    SELECT COUNT(*) 
    FROM pembayaran pb 
    JOIN pemeriksaan pr ON pb.pemeriksaan_id = pr.id 
    WHERE pr.pemilik_id = ? AND pr.status = 'Selesai' AND pb.status = 'Belum Lunas'
");
$stmtB->execute([$pemilikId]);
$totalBelumLunas = $stmtB->fetchColumn();

$daftarHewan = $pemilik->getDaftarHewan();

$pageTitle = "Dashboard Pemilik";
require_once 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Halo, <?= htmlspecialchars($pemilik->getNama()) ?>!</h3>
        <span class="text-muted small">
            Telp: <?= htmlspecialchars($dataP['telepon']) ?> | Alamat: <?= htmlspecialchars($dataP['alamat']) ?>
        </span>
    </div>
    <div>
        <a href="buat_janji.php" class="btn btn-outline-dark btn-sm me-1">+ Buat Janji</a>
        <a href="tambah_hewan.php" class="btn btn-dark btn-sm">+ Tambah Hewan</a>
    </div>
</div>

<!-- STATS (MONOKROM) -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 border-start border-2 border-dark shadow-sm">
            <div class="small text-muted">Total Hewan Terdaftar</div>
            <div class="fs-4 fw-bold text-dark"><?= count($daftarHewan) ?> <small class="fs-6 fw-normal text-muted">ekor</small></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-start border-2 border-dark shadow-sm">
            <div class="small text-muted">Menunggu Periksa</div>
            <div class="fs-4 fw-bold text-dark"><?= $totalMenunggu ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-start border-2 border-dark shadow-sm">
            <div class="small text-muted">Tagihan Belum Lunas</div>
            <div class="fs-4 fw-bold text-dark"><?= $totalBelumLunas ?></div>
        </div>
    </div>
</div>

<!-- TABEL HEWAN -->
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Daftar Hewan Peliharaan</h6>
        <span class="badge bg-secondary">Total: <?= count($daftarHewan) ?></span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($daftarHewan)): ?>
            <div class="p-4 text-center text-muted">
                Belum ada hewan terdaftar. <a href="tambah_hewan.php" class="text-dark fw-bold">Tambah hewan</a>.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Nama & Jenis Hewan</th>
                            <th>Karakteristik</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftarHewan as $i => $hewan): ?>
                            <tr>
                                <td class="ps-3 fw-bold text-muted"><?= $i + 1 ?></td>
                                <td><?= $hewan->tampilkanInfo() ?></td>
                                <td><span class="badge bg-light text-dark border"><?= ($hewan instanceof Kucing) ? 'Jenis Bulu: ' . htmlspecialchars($rowsH[$i]['jenis_bulu'] ?? '-') : 'Ras: ' . htmlspecialchars($rowsH[$i]['ras'] ?? '-') ?></span></td>
                                <td class="text-end pe-3">
                                    <a href="buat_janji.php?hewan_id=<?= (int)$rowsH[$i]['id'] ?>" class="btn btn-outline-dark btn-sm">
                                        Buat Janji
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>
