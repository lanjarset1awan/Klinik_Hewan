<?php
// tambah_hewan.php - Tambah Hewan (Menggunakan OOP Kucing / Anjing)
require_once 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pemilik') {
    $_SESSION['error'] = "Silakan login sebagai pemilik hewan.";
    header("Location: index.php");
    exit;
}

$pemilikId = (int)$_SESSION['id'];

// PROSES SIMPAN HEWAN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis      = $_POST['jenis'] ?? '';
    $nama       = trim($_POST['nama'] ?? '');
    $umur       = (int)($_POST['umur'] ?? 0);
    $jenisBulu  = $jenis === 'Kucing' ? trim($_POST['jenis_bulu'] ?? '') : null;
    $ras        = $jenis === 'Anjing' ? trim($_POST['ras'] ?? '') : null;

    if ($nama && $umur > 0 && in_array($jenis, ['Kucing', 'Anjing'])) {
        // Penerapan OOP: Instansiasi Objek Sesuai Subclass Hewan
        if ($jenis === 'Kucing') {
            $hewan = new Kucing(0, $nama, $umur, $jenisBulu ?? '-');
        } else {
            $hewan = new Anjing(0, $nama, $umur, $ras ?? '-');
        }

        // Simpan ke database
        $stmt = $pdo->prepare("INSERT INTO hewan (pemilik_id, jenis, nama, umur, jenis_bulu, ras) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $pemilikId,
            $jenis,
            $hewan->getNamaHewan(),
            $hewan->getUmur(),
            $jenis === 'Kucing' ? ($jenisBulu !== '' ? $jenisBulu : '-') : null,
            $jenis === 'Anjing' ? ($ras !== '' ? $ras : '-') : null
        ]);

        $_SESSION['success'] = "Hewan " . $hewan->getNamaHewan() . " (" . $jenis . ") berhasil didaftarkan!";
        header("Location: dashboard_pemilik.php");
        exit;
    }

    $_SESSION['error'] = "Data hewan tidak lengkap.";
    header("Location: tambah_hewan.php");
    exit;
}

$pageTitle = "Tambah Hewan";
require_once 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm p-3">
            <div class="card-body">
                <h5 class="fw-bold mb-3 text-dark">Daftarkan Hewan Baru</h5>

                <form method="POST" action="tambah_hewan.php">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">PILIH JENIS HEWAN</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis" id="jk" value="Kucing" checked onchange="toggle()">
                                <label class="form-check-label fw-semibold" for="jk">🐱 Kucing</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis" id="ja" value="Anjing" onchange="toggle()">
                                <label class="form-check-label fw-semibold" for="ja">🐶 Anjing</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Hewan</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Milo" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Umur (Tahun)</label>
                        <input type="number" name="umur" class="form-control" min="1" value="1" required>
                    </div>

                    <div class="mb-3" id="g_bulu">
                        <label class="form-label small fw-semibold">Jenis Bulu Kucing</label>
                        <input type="text" name="jenis_bulu" id="in_bulu" class="form-control" placeholder="Contoh: Pendek / Lebat / Persia">
                    </div>

                    <div class="mb-3 d-none" id="g_ras">
                        <label class="form-label small fw-semibold">Ras Anjing</label>
                        <input type="text" name="ras" id="in_ras" class="form-control" placeholder="Contoh: Golden Retriever / Husky">
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="dashboard_pemilik.php" class="btn btn-outline-secondary">Kembali</a>
                        <button type="submit" class="btn btn-dark">Simpan Hewan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggle() {
    const isKucing = document.getElementById('jk').checked;
    document.getElementById('g_bulu').classList.toggle('d-none', !isKucing);
    document.getElementById('g_ras').classList.toggle('d-none', isKucing);
}
toggle();
</script>

<?php require_once 'footer.php'; ?>
