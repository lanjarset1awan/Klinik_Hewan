<?php
// periksa.php - Form Pemeriksaan Dokter (Menggunakan OOP DokterHewan & Pemeriksaan)
require_once 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'dokter') {
    $_SESSION['error'] = "Silakan login sebagai dokter hewan.";
    header("Location: index.php");
    exit;
}

$dokterId = (int)$_SESSION['id'];
$pemeriksaanId = (int)($_GET['id'] ?? 0);

// Ambil data janji pemeriksaan dari DB
$sql = "
    SELECT 
        pr.id AS id_pemeriksaan, pr.tanggal, pr.status, pr.diagnosis, pr.resep,
        h.id AS id_hewan, h.nama AS nama_hewan, h.jenis AS jenis_hewan, h.umur AS umur_hewan, h.jenis_bulu, h.ras,
        p.id AS id_pemilik, p.nama AS nama_pemilik, p.telepon AS telepon_pemilik, p.alamat AS alamat_pemilik,
        d.id AS id_dokter, d.nama AS nama_dokter, d.telepon AS telepon_dokter, d.spesialisasi AS spesialisasi_dokter,
        pb.id AS id_pembayaran, pb.total_biaya, pb.status AS status_pembayaran
    FROM pemeriksaan pr
    JOIN hewan h ON pr.hewan_id = h.id
    JOIN pemilik p ON pr.pemilik_id = p.id
    JOIN dokter d ON pr.dokter_id = d.id
    LEFT JOIN pembayaran pb ON pr.id = pb.pemeriksaan_id
    WHERE pr.id = ? AND pr.dokter_id = ?
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$pemeriksaanId, $dokterId]);
$r = $stmt->fetch();

if (!$r || $r['status'] !== 'Menunggu') {
    $_SESSION['error'] = "Data pemeriksaan tidak valid atau sudah selesai.";
    header("Location: dashboard_dokter.php");
    exit;
}

// Rekonstruksi Objek OOP Sesuai Class Diagram
$pemilik = new PemilikHewan((int)$r['id_pemilik'], $r['nama_pemilik'], $r['telepon_pemilik'], $r['alamat_pemilik']);
$dokter  = new DokterHewan((int)$r['id_dokter'], $r['nama_dokter'], $r['telepon_dokter'], $r['spesialisasi_dokter']);
if ($r['jenis_hewan'] === 'Kucing') {
    $hewan = new Kucing((int)$r['id_hewan'], $r['nama_hewan'], (int)$r['umur_hewan'], $r['jenis_bulu'] ?? '-');
} else {
    $hewan = new Anjing((int)$r['id_hewan'], $r['nama_hewan'], (int)$r['umur_hewan'], $r['ras'] ?? '-');
}
$pembayaran = new Pembayaran((int)$r['id_pembayaran'], (float)$r['total_biaya']);
$pembayaran->setStatus($r['status_pembayaran'] ?? 'Belum Lunas');

$pemeriksaan = new Pemeriksaan(
    $r['tanggal'],
    $pemilik,
    $dokter,
    $hewan
);
$pemeriksaan->setPembayaran($pembayaran);

// PROSES SIMPAN TINDAKAN DOKTER DENGAN OOP
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $diagnosis = trim($_POST['diagnosis'] ?? '');
    $resep     = trim($_POST['resep'] ?? '');
    $biaya     = (float)($_POST['biaya'] ?? 0);

    if ($diagnosis && $resep && $biaya >= 0) {
        // Penerapan OOP Method Dokter: periksaHewan dan buatResep
        $dokter->periksaHewan($pemeriksaan, $diagnosis);
        $dokter->buatResep($pemeriksaan, $resep);
        $pemeriksaan->getPembayaran()->setTotalBiaya($biaya);

        // Simpan perubahan state objek ke database
        $stmtUp = $pdo->prepare("UPDATE pemeriksaan SET diagnosis = ?, resep = ?, status = ? WHERE id = ?");
        $stmtUp->execute([
            $pemeriksaan->getDiagnosis(),
            $pemeriksaan->getResep(),
            $pemeriksaan->getStatus(),
            $pemeriksaanId
        ]);

        $stmtBayar = $pdo->prepare("UPDATE pembayaran SET total_biaya = ? WHERE pemeriksaan_id = ?");
        $stmtBayar->execute([$pemeriksaan->getPembayaran()->getTotalBiaya(), $pemeriksaanId]);

        $_SESSION['success'] = "Pemeriksaan berhasil diselesaikan dan rekam medis tersimpan!";
        header("Location: rekam_medis.php");
        exit;
    }

    $_SESSION['error'] = "Mohon lengkapi semua kolom pemeriksaan.";
    header("Location: periksa.php?id=" . $pemeriksaanId);
    exit;
}

$pageTitle = "Periksa Pasien";
require_once 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm p-3">
            <div class="card-body">
                <h5 class="fw-bold mb-3 text-dark">Form Pemeriksaan Pasien #<?= $pemeriksaanId ?></h5>

                <div class="bg-light p-3 rounded mb-3 small border">
                    <div class="row">
                        <div class="col-6">
                            <span class="text-muted d-block">Pasien Hewan (Objek):</span>
                            <?= $pemeriksaan->getHewan()->tampilkanInfo() ?>
                        </div>
                        <div class="col-6">
                            <span class="text-muted d-block">Pemilik Hewan (Objek):</span>
                            <strong><?= htmlspecialchars($pemeriksaan->getPemilik()->getNama()) ?></strong> (<?= htmlspecialchars($r['telepon_pemilik']) ?>)
                        </div>
                    </div>
                </div>

                <form method="POST" action="periksa.php?id=<?= $pemeriksaanId ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Diagnosis Medis</label>
                        <textarea name="diagnosis" class="form-control" rows="3" placeholder="Tuliskan hasil diagnosa penyakit pasien..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Resep Obat / Instruksi</label>
                        <textarea name="resep" class="form-control" rows="3" placeholder="Tuliskan resep obat yang diberikan..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Total Biaya Pemeriksaan (Rp)</label>
                        <input type="number" name="biaya" class="form-control" placeholder="100000" min="0" step="5000" required>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="dashboard_dokter.php" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-dark">Simpan & Selesaikan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
