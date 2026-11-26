<?php
// rekam_medis.php - Arsip Rekam Medis Dokter (Tampilan Persis Seperti Versi MVC)
require_once 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'dokter') {
    $_SESSION['error'] = "Silakan login sebagai dokter hewan.";
    header("Location: index.php");
    exit;
}

$dokterId = (int)$_SESSION['id'];

// Ambil riwayat rekam medis dokter ini
$sql = "
    SELECT 
        pr.id AS id_pemeriksaan, pr.tanggal, pr.diagnosis, pr.resep,
        h.nama AS nama_hewan, h.jenis AS jenis_hewan, h.umur AS umur_hewan,
        p.nama AS nama_pemilik, p.telepon AS telepon_pemilik,
        pb.total_biaya, pb.status AS status_pembayaran, pb.metode
    FROM pemeriksaan pr
    JOIN hewan h ON pr.hewan_id = h.id
    JOIN pemilik p ON pr.pemilik_id = p.id
    LEFT JOIN pembayaran pb ON pr.id = pb.pemeriksaan_id
    WHERE pr.dokter_id = ? AND pr.status = 'Selesai'
    ORDER BY pr.id DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$dokterId]);
$daftarRekamMedis = $stmt->fetchAll();

$pageTitle = "Arsip Rekam Medis";
require_once 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 text-dark">Arsip Rekam Medis Selesai</h4>
    <a href="dashboard_dokter.php" class="btn btn-outline-dark btn-sm">Kembali ke Antrean</a>
</div>

<?php if (empty($daftarRekamMedis)): ?>
    <div class="card p-4 text-center text-muted">Belum ada rekam medis yang selesai.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($daftarRekamMedis as $m): ?>
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <h6 class="fw-bold mb-0">
                                <?= $m['jenis_hewan'] === 'Kucing' ? '🐱' : '🐶' ?> <?= htmlspecialchars($m['nama_hewan']) ?>
                            </h6>
                            <span class="badge bg-dark">Selesai</span>
                        </div>

                        <div class="small text-muted mb-2">
                            Tanggal: <?= date('d/m/Y', strtotime($m['tanggal'])) ?> | Pemilik: <?= htmlspecialchars($m['nama_pemilik']) ?>
                        </div>

                        <div class="bg-light p-2 rounded small mb-2 border">
                            <div><strong>Diagnosis:</strong> <?= nl2br(htmlspecialchars($m['diagnosis'])) ?></div>
                            <div><strong>Resep:</strong> <?= nl2br(htmlspecialchars($m['resep'])) ?></div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                            <span>Biaya: <strong>Rp <?= number_format($m['total_biaya'], 0, ',', '.') ?></strong></span>
                            <?php if ($m['status_pembayaran'] === 'Lunas'): ?>
                                <span class="badge bg-dark">Lunas (<?= htmlspecialchars($m['metode']) ?>)</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Belum Lunas</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once 'footer.php'; ?>
