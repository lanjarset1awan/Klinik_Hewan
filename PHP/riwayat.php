<?php
// riwayat.php - Riwayat Pemeriksaan & Tagihan (Tampilan Persis Seperti Versi MVC)
require_once 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pemilik') {
    $_SESSION['error'] = "Silakan login sebagai pemilik hewan.";
    header("Location: index.php");
    exit;
}

$pemilikId = (int)$_SESSION['id'];

// Ambil riwayat
$sql = "
    SELECT 
        pr.id AS id_pemeriksaan, pr.tanggal, pr.diagnosis, pr.resep, pr.status AS status_pemeriksaan,
        d.nama AS nama_dokter, d.spesialisasi AS spesialisasi_dokter,
        h.nama AS nama_hewan, h.jenis AS jenis_hewan, h.umur AS umur_hewan, h.jenis_bulu, h.ras,
        pb.id AS id_pembayaran, pb.total_biaya, pb.status AS status_pembayaran, pb.metode
    FROM pemeriksaan pr
    JOIN dokter d ON pr.dokter_id = d.id
    JOIN hewan h ON pr.hewan_id = h.id
    LEFT JOIN pembayaran pb ON pr.id = pb.pemeriksaan_id
    WHERE pr.pemilik_id = ?
    ORDER BY pr.id DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$pemilikId]);
$daftarRiwayat = $stmt->fetchAll();

$pageTitle = "Riwayat Pemeriksaan";
require_once 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 text-dark">Riwayat Pemeriksaan & Rekam Medis</h4>
    <a href="buat_janji.php" class="btn btn-dark btn-sm">+ Buat Janji</a>
</div>

<?php if (empty($daftarRiwayat)): ?>
    <div class="card p-4 text-center text-muted">Belum ada riwayat pemeriksaan.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($daftarRiwayat as $r): ?>
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <h6 class="fw-bold mb-0">
                                <?= $r['jenis_hewan'] === 'Kucing' ? '🐱' : '🐶' ?> <?= htmlspecialchars($r['nama_hewan']) ?>
                            </h6>
                            <span class="badge <?= $r['status_pemeriksaan'] === 'Selesai' ? 'bg-dark' : 'bg-secondary' ?>">
                                <?= $r['status_pemeriksaan'] ?>
                            </span>
                        </div>

                        <div class="small text-muted mb-2">
                            Tanggal: <?= date('d/m/Y', strtotime($r['tanggal'])) ?> | Dokter: <?= htmlspecialchars($r['nama_dokter']) ?>
                        </div>

                        <?php if ($r['status_pemeriksaan'] === 'Selesai'): ?>
                            <div class="bg-light p-2 rounded small mb-2 border">
                                <div><strong>Diagnosis:</strong> <?= nl2br(htmlspecialchars($r['diagnosis'] ?? '-')) ?></div>
                                <div><strong>Resep:</strong> <?= nl2br(htmlspecialchars($r['resep'] ?? '-')) ?></div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="fw-bold">Biaya: Rp <?= number_format($r['total_biaya'] ?? 0, 0, ',', '.') ?></span>
                                <?php if (($r['status_pembayaran'] ?? '') === 'Lunas'): ?>
                                    <span class="badge bg-dark">Lunas (<?= htmlspecialchars($r['metode'] ?? '') ?>)</span>
                                <?php else: ?>
                                    <a href="bayar.php?id=<?= $r['id_pemeriksaan'] ?>" class="btn btn-dark btn-sm">
                                        Bayar Sekarang
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-secondary py-1 px-2 small mb-0 border">
                                Menunggu giliran pemeriksaan oleh dokter.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once 'footer.php'; ?>
