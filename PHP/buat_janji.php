<?php
// buat_janji.php - Buat Janji (Tampilan Persis Seperti Versi MVC)
require_once 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pemilik') {
    $_SESSION['error'] = "Silakan login sebagai pemilik hewan.";
    header("Location: index.php");
    exit;
}

$pemilikId = (int)$_SESSION['id'];
$selectedHewanId = (int)($_GET['hewan_id'] ?? 0);

// PROSES SIMPAN JANJI
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hewanId  = (int)($_POST['hewan_id'] ?? 0);
    $dokterId = (int)($_POST['dokter_id'] ?? 0);
    $tanggal  = trim($_POST['tanggal'] ?? '');

    if ($hewanId && $dokterId && $tanggal) {
        $stmt = $pdo->prepare("INSERT INTO pemeriksaan (tanggal, pemilik_id, dokter_id, hewan_id, status) VALUES (?, ?, ?, ?, 'Menunggu')");
        $stmt->execute([$tanggal, $pemilikId, $dokterId, $hewanId]);
        $pemeriksaanId = (int)$pdo->lastInsertId();

        $stmtBayar = $pdo->prepare("INSERT INTO pembayaran (pemeriksaan_id, total_biaya, status) VALUES (?, 0, 'Belum Lunas')");
        $stmtBayar->execute([$pemeriksaanId]);

        $_SESSION['success'] = "Janji pemeriksaan berhasil dibuat!";
        header("Location: riwayat.php");
        exit;
    }

    $_SESSION['error'] = "Mohon lengkapi semua kolom janji.";
    header("Location: buat_janji.php");
    exit;
}

// Ambil data untuk form
$stmtH = $pdo->prepare("SELECT * FROM hewan WHERE pemilik_id = ? ORDER BY nama ASC");
$stmtH->execute([$pemilikId]);
$daftarHewan = $stmtH->fetchAll();

$daftarDokter = $pdo->query("SELECT * FROM dokter ORDER BY nama ASC")->fetchAll();

$pageTitle = "Buat Janji";
require_once 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm p-3">
            <div class="card-body">
                <h5 class="fw-bold mb-3 text-dark">Buat Janji Pemeriksaan</h5>

                <?php if (empty($daftarHewan)): ?>
                    <div class="alert alert-secondary border">
                        Anda belum memiliki hewan terdaftar. <a href="tambah_hewan.php" class="text-dark fw-bold">Daftarkan hewan dulu</a>.
                    </div>
                <?php else: ?>
                    <form method="POST" action="buat_janji.php">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Pilih Hewan</label>
                            <select name="hewan_id" class="form-select" required>
                                <option value="">-- Pilih Hewan --</option>
                                <?php foreach ($daftarHewan as $h): ?>
                                    <option value="<?= $h['id'] ?>" <?= $selectedHewanId === (int)$h['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($h['nama']) ?> (<?= htmlspecialchars($h['jenis']) ?>, <?= (int)$h['umur'] ?> thn)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Pilih Dokter</label>
                            <select name="dokter_id" class="form-select" required>
                                <option value="">-- Pilih Dokter --</option>
                                <?php foreach ($daftarDokter as $d): ?>
                                    <option value="<?= $d['id'] ?>">
                                        <?= htmlspecialchars($d['nama']) ?> - Spesialisasi: <?= htmlspecialchars($d['spesialisasi']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tanggal Pemeriksaan</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="dashboard_pemilik.php" class="btn btn-outline-secondary">Kembali</a>
                            <button type="submit" class="btn btn-dark">Ajukan Janji</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
