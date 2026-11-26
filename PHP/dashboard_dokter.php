<?php
// dashboard_dokter.php - Dashboard Dokter (Menggunakan OOP DokterHewan)
require_once 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'dokter') {
    $_SESSION['error'] = "Silakan login sebagai dokter hewan.";
    header("Location: index.php");
    exit;
}

$dokterId = (int)$_SESSION['id'];

// Ambil info dokter dan instansiasi ke Class OOP DokterHewan
$stmtD = $pdo->prepare("SELECT * FROM dokter WHERE id = ?");
$stmtD->execute([$dokterId]);
$dataD = $stmtD->fetch();

$dokter = new DokterHewan(
    (int)$dataD['id'],
    $dataD['nama'],
    $dataD['telepon'],
    $dataD['spesialisasi']
);

// Ambil antrean pasien menunggu
$sqlAntrean = "
    SELECT 
        pr.id AS id_pemeriksaan, pr.tanggal, pr.status,
        h.nama AS nama_hewan, h.jenis AS jenis_hewan, h.umur AS umur_hewan, h.jenis_bulu, h.ras,
        p.nama AS nama_pemilik, p.telepon AS telepon_pemilik
    FROM pemeriksaan pr
    JOIN hewan h ON pr.hewan_id = h.id
    JOIN pemilik p ON pr.pemilik_id = p.id
    WHERE pr.dokter_id = ? AND pr.status = 'Menunggu'
    ORDER BY pr.tanggal ASC, pr.id ASC
";
$stmtA = $pdo->prepare($sqlAntrean);
$stmtA->execute([$dokterId]);
$antrean = $stmtA->fetchAll();

// Total selesai
$stmtS = $pdo->prepare("SELECT COUNT(*) FROM pemeriksaan WHERE dokter_id = ? AND status = 'Selesai'");
$stmtS->execute([$dokterId]);
$totalSelesai = $stmtS->fetchColumn();

$pageTitle = "Dashboard Dokter";
require_once 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0 text-dark">Ruang Praktik <?= htmlspecialchars($dokter->getNama()) ?> 🩺</h3>
        <span class="text-muted small">
            Spesialisasi: <strong><?= htmlspecialchars($dokter->getSpesialisasi()) ?></strong> | Telp: <?= htmlspecialchars($dataD['telepon']) ?>
        </span>
    </div>
    <a href="rekam_medis.php" class="btn btn-outline-dark btn-sm">
        Lihat Semua Rekam Medis (<?= $totalSelesai ?>)
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Antrean Pasien Menunggu Pemeriksaan</h6>
        <span class="badge bg-secondary"><?= count($antrean) ?> Pasien Menunggu</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($antrean)): ?>
            <div class="p-4 text-center text-muted">Tidak ada pasien yang menunggu antrean.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Tanggal</th>
                            <th>Pasien Hewan</th>
                            <th>Pemilik</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($antrean as $i => $row): ?>
                            <tr>
                                <td class="ps-3 fw-bold text-muted"><?= $i + 1 ?></td>
                                <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                <td>
                                    <strong><?= ($row['jenis_hewan'] === 'Kucing' ? '🐱' : '🐶') ?> <?= htmlspecialchars($row['nama_hewan']) ?></strong>
                                    <span class="badge bg-light text-dark border ms-1"><?= $row['jenis_hewan'] ?>, <?= $row['umur_hewan'] ?> thn</span>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['nama_pemilik']) ?> 
                                    <span class="text-muted small">(<?= htmlspecialchars($row['telepon_pemilik']) ?>)</span>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="periksa.php?id=<?= $row['id_pemeriksaan'] ?>" class="btn btn-dark btn-sm">
                                        Periksa Pasien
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
