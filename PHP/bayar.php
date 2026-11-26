<?php
// bayar.php - Pembayaran Tagihan (Penerapan Polimorfisme Subclass Pembayaran Sesuai Java)
require_once 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pemilik') {
    $_SESSION['error'] = "Silakan login sebagai pemilik hewan.";
    header("Location: index.php");
    exit;
}

$pemilikId = (int)$_SESSION['id'];
$pemeriksaanId = (int)($_GET['id'] ?? 0);

// Ambil data pemeriksaan & tagihan dari DB
$sql = "
    SELECT 
        pr.id AS id_pemeriksaan, pr.tanggal, pr.diagnosis, pr.resep, pr.status AS status_pemeriksaan,
        p.id AS id_pemilik, p.nama AS nama_pemilik, p.telepon AS telepon_pemilik, p.alamat AS alamat_pemilik,
        d.id AS id_dokter, d.nama AS nama_dokter, d.telepon AS telepon_dokter, d.spesialisasi AS spesialisasi_dokter,
        h.id AS id_hewan, h.nama AS nama_hewan, h.jenis AS jenis_hewan, h.umur AS umur_hewan, h.jenis_bulu, h.ras,
        pb.id AS id_pembayaran, pb.total_biaya, pb.status AS status_pembayaran
    FROM pemeriksaan pr
    JOIN pemilik p ON pr.pemilik_id = p.id
    JOIN dokter d ON pr.dokter_id = d.id
    JOIN hewan h ON pr.hewan_id = h.id
    LEFT JOIN pembayaran pb ON pr.id = pb.pemeriksaan_id
    WHERE pr.id = ? AND pr.pemilik_id = ?
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$pemeriksaanId, $pemilikId]);
$r = $stmt->fetch();

if (!$r) {
    $_SESSION['error'] = "Data tagihan tidak ditemukan.";
    header("Location: riwayat.php");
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
$pembayaranAwal = new Pembayaran((int)$r['id_pembayaran'], (float)$r['total_biaya']);
$pembayaranAwal->setStatus($r['status_pembayaran'] ?? 'Belum Lunas');

$pemeriksaan = new Pemeriksaan(
    $r['tanggal'],
    $pemilik,
    $dokter,
    $hewan
);
$pemeriksaan->setPembayaran($pembayaranAwal);
if (!empty($r['diagnosis'])) {
    $pemeriksaan->catatDiagnosis($r['diagnosis']);
}
if (!empty($r['resep'])) {
    $pemeriksaan->catatResep($r['resep']);
}
if ($r['status_pemeriksaan'] === 'Selesai') {
    $pemeriksaan->selesaikanPemeriksaan();
}

// PROSES PEMBAYARAN MENGGUNAKAN POLIMORFISME
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idBayar = (int)($_POST['id_pembayaran'] ?? 0);
    $metode  = $_POST['metode'] ?? '';
    $total   = (float)($_POST['total_biaya'] ?? 0);

    // Penerapan Polimorfisme: Memanggil prosesPembayaran() pada Subclass yang Sesuai Kode Java
    if ($metode === 'Tunai') {
        $uang = (float)($_POST['uang_diterima'] ?? 0);
        $bayar = new PembayaranTunai($idBayar, $total, $uang);
        
        ob_start();
        $bayar->prosesPembayaran();
        ob_end_clean();

        if ($bayar->getStatus() === "Lunas") {
            $kembalian = $uang - $total;
            $stmtUp = $pdo->prepare("UPDATE pembayaran SET metode = 'Tunai', uang_diterima = ?, status = 'Lunas' WHERE id = ?");
            $stmtUp->execute([$uang, $idBayar]);

            $_SESSION['success'] = "Pembayaran tunai berhasil! Total: Rp " . number_format($total, 0, ',', '.') . " | Kembalian: Rp " . number_format($kembalian, 0, ',', '.');
            header("Location: riwayat.php");
            exit;
        } else {
            $kekurangan = $total - $uang;
            $_SESSION['error'] = "Pembayaran gagal! Uang tunai kurang sebesar Rp " . number_format($kekurangan, 0, ',', '.');
            header("Location: bayar.php?id=" . $pemeriksaanId);
            exit;
        }
    } elseif ($metode === 'Transfer') {
        $bank = trim($_POST['nama_bank'] ?? '');
        if (!empty($bank)) {
            $bayar = new PembayaranTransfer($idBayar, $total, $bank);
            
            ob_start();
            $bayar->prosesPembayaran();
            ob_end_clean();

            if ($bayar->getStatus() === "Lunas") {
                $stmtUp = $pdo->prepare("UPDATE pembayaran SET metode = 'Transfer', nama_bank = ?, uang_diterima = ?, status = 'Lunas' WHERE id = ?");
                $stmtUp->execute([$bank, $total, $idBayar]);

                $_SESSION['success'] = "Pembayaran Transfer Bank " . $bank . " sebesar Rp " . number_format($total, 0, ',', '.') . " berhasil diverifikasi (Lunas)!";
                header("Location: riwayat.php");
                exit;
            }
        } else {
            $_SESSION['error'] = "Silakan masukkan nama bank transfer.";
            header("Location: bayar.php?id=" . $pemeriksaanId);
            exit;
        }
    }
}

$pageTitle = "Pembayaran";
require_once 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm p-3">
            <div class="card-body">
                <h5 class="fw-bold mb-3 text-dark">Pembayaran Tagihan Pemeriksaan</h5>

                <div class="bg-light p-3 rounded mb-3 small border">
                    <div>Pasien: <strong><?= htmlspecialchars($pemeriksaan->getHewan()->getNamaHewan()) ?></strong></div>
                    <div>Dokter: <strong><?= htmlspecialchars($pemeriksaan->getDokter()->getNama()) ?></strong></div>
                    <div>Diagnosis: <?= htmlspecialchars($pemeriksaan->getDiagnosis() ?? '-') ?></div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total Tagihan:</span>
                        <span class="fs-5 fw-bold text-dark">Rp <?= number_format($pemeriksaan->getPembayaran()->getTotalBiaya(), 0, ',', '.') ?></span>
                    </div>
                </div>

                <form method="POST" action="bayar.php?id=<?= $pemeriksaanId ?>">
                    <input type="hidden" name="id_pembayaran" value="<?= $pemeriksaan->getPembayaran()->getIdPembayaran() ?>">
                    <input type="hidden" name="pemeriksaan_id" value="<?= $pemeriksaanId ?>">
                    <input type="hidden" name="total_biaya" id="total_biaya" value="<?= $pemeriksaan->getPembayaran()->getTotalBiaya() ?>">

                    <label class="form-label small fw-bold text-muted">METODE PEMBAYARAN (POLIMORFISME OOP)</label>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="metode" id="mt" value="Tunai" checked onchange="toggleM()">
                            <label class="btn btn-outline-dark w-100 py-2" for="mt">💵 Tunai (Kasir)</label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="metode" id="mtr" value="Transfer" onchange="toggleM()">
                            <label class="btn btn-outline-dark w-100 py-2" for="mtr">🏦 Transfer Bank</label>
                        </div>
                    </div>

                    <div id="p_tunai" class="mb-3">
                        <label class="form-label small fw-semibold">Uang Diterima (Rp)</label>
                        <input type="number" name="uang_diterima" id="in_uang" class="form-control" value="<?= $pemeriksaan->getPembayaran()->getTotalBiaya() ?>" oninput="hitungK()">
                        <div class="small mt-1 text-muted">Kembalian: <strong id="out_k" class="text-dark">Rp 0</strong></div>
                    </div>

                    <div id="p_transfer" class="mb-3 d-none">
                        <div class="alert alert-secondary py-2 small mb-2 border">BCA: <strong>1234567890</strong> a.n. Klinik Hewan</div>
                        <label class="form-label small fw-semibold">Nama Bank Pengirim</label>
                        <input type="text" name="nama_bank" id="in_bank" class="form-control" placeholder="Contoh: BCA / Mandiri">
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="riwayat.php" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-dark">Bayar Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const total = <?= (float)$pemeriksaan->getPembayaran()->getTotalBiaya() ?>;
function toggleM() {
    const isTunai = document.getElementById('mt').checked;
    document.getElementById('p_tunai').classList.toggle('d-none', !isTunai);
    document.getElementById('p_transfer').classList.toggle('d-none', isTunai);
    document.getElementById('in_uang').required = isTunai;
    document.getElementById('in_bank').required = !isTunai;
    if (isTunai) hitungK();
}
function hitungK() {
    const uang = parseFloat(document.getElementById('in_uang').value) || 0;
    const sisa = uang - total;
    const el = document.getElementById('out_k');
    if (sisa >= 0) {
        el.innerText = 'Rp ' + sisa.toLocaleString('id-ID');
        el.className = 'text-dark fw-bold';
    } else {
        el.innerText = 'Uang Kurang (Rp ' + Math.abs(sisa).toLocaleString('id-ID') + ')';
        el.className = 'text-secondary fw-bold';
    }
}
toggleM();
</script>

<?php require_once 'footer.php'; ?>
