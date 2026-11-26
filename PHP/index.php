<?php
// index.php - Halaman Login (Tampilan Persis Seperti Versi MVC)
require_once 'koneksi.php';

// Jika sudah login, redirect sesuai role
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'pemilik') {
        header("Location: dashboard_pemilik.php");
        exit;
    } elseif ($_SESSION['role'] === 'dokter') {
        header("Location: dashboard_dokter.php");
        exit;
    }
}

// 1. PROSES LOGIN PEMILIK
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'login_pemilik') {
    $nama = trim($_POST['nama'] ?? '');
    if (!empty($nama)) {
        $stmt = $pdo->prepare("SELECT * FROM pemilik WHERE LOWER(nama) = LOWER(?)");
        $stmt->execute([$nama]);
        $pemilik = $stmt->fetch();

        if ($pemilik) {
            $_SESSION['role']    = 'pemilik';
            $_SESSION['id']      = $pemilik['id'];
            $_SESSION['nama']    = $pemilik['nama'];
            $_SESSION['success'] = "Selamat datang, " . $pemilik['nama'] . "!";
            header("Location: dashboard_pemilik.php");
            exit;
        } else {
            $_SESSION['error'] = "Nama '$nama' belum terdaftar. Silakan daftar baru.";
        }
    } else {
        $_SESSION['error'] = "Silakan masukkan nama pemilik.";
    }
    header("Location: index.php");
    exit;
}

// 2. PROSES DAFTAR PEMILIK
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'daftar_pemilik') {
    $nama    = trim($_POST['nama'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $alamat  = trim($_POST['alamat'] ?? '');

    if ($nama && $telepon && $alamat) {
        $stmt = $pdo->prepare("INSERT INTO pemilik (nama, telepon, alamat) VALUES (?, ?, ?)");
        $stmt->execute([$nama, $telepon, $alamat]);
        $newId = $pdo->lastInsertId();

        $_SESSION['role']    = 'pemilik';
        $_SESSION['id']      = $newId;
        $_SESSION['nama']    = $nama;
        $_SESSION['success'] = "Registrasi berhasil! Selamat datang, " . $nama;
        header("Location: dashboard_pemilik.php");
        exit;
    }

    $_SESSION['error'] = "Semua bidang wajib diisi.";
    header("Location: index.php");
    exit;
}

// 3. PROSES LOGIN DOKTER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'login_dokter') {
    $id = (int)($_POST['dokter_id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM dokter WHERE id = ?");
        $stmt->execute([$id]);
        $dokter = $stmt->fetch();

        if ($dokter) {
            $_SESSION['role']         = 'dokter';
            $_SESSION['id']           = $dokter['id'];
            $_SESSION['nama']         = $dokter['nama'];
            $_SESSION['spesialisasi'] = $dokter['spesialisasi'];
            $_SESSION['success']      = "Selamat datang kembali, " . $dokter['nama'] . "!";
            header("Location: dashboard_dokter.php");
            exit;
        }
    }
    $_SESSION['error'] = "Silakan pilih dokter dengan benar.";
    header("Location: index.php");
    exit;
}

// Ambil data untuk form
$daftarPemilik = $pdo->query("SELECT * FROM pemilik ORDER BY nama ASC")->fetchAll();
$daftarDokter  = $pdo->query("SELECT * FROM dokter ORDER BY nama ASC")->fetchAll();

$pageTitle = "Login - Klinik Hewan";
require_once 'header.php';
?>

<div class="row justify-content-center py-4">
    <div class="col-lg-9">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-dark">Sistem Klinik Hewan</h2>
            <p class="text-muted">Masuk untuk mengelola janji pemeriksaan dan rekam medis</p>
        </div>

        <div class="row g-4">
            <!-- PORTAL PEMILIK -->
            <div class="col-md-6">
                <div class="card shadow-sm h-100 p-3">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-dark mb-3">
                            <i class="bi bi-person me-1"></i> Pemilik Hewan
                        </h5>

                        <ul class="nav nav-pills nav-fill mb-3" id="tabP" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active py-1" data-bs-toggle="pill" data-bs-target="#tab-login-p" type="button">Masuk</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link py-1" data-bs-toggle="pill" data-bs-target="#tab-reg-p" type="button">Daftar Baru</button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- Form Login Pemilik -->
                            <div class="tab-pane fade show active" id="tab-login-p">
                                <form method="POST" action="index.php">
                                    <input type="hidden" name="aksi" value="login_pemilik">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Nama Pemilik</label>
                                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama..." required list="list-pemilik">
                                        <datalist id="list-pemilik">
                                            <?php foreach ($daftarPemilik as $p): ?>
                                                <option value="<?= htmlspecialchars($p['nama']) ?>">
                                            <?php endforeach; ?>
                                        </datalist>
                                    </div>
                                    <button type="submit" class="btn btn-dark w-100">Masuk sebagai Pemilik</button>
                                </form>
                            </div>

                            <!-- Form Register Pemilik -->
                            <div class="tab-pane fade" id="tab-reg-p">
                                <form method="POST" action="index.php">
                                    <input type="hidden" name="aksi" value="daftar_pemilik">
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                                        <input type="text" name="nama" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Nomor Telepon</label>
                                        <input type="tel" name="telepon" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Alamat</label>
                                        <textarea name="alamat" class="form-control form-control-sm" rows="2" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-dark btn-sm w-100">Daftar & Masuk</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PORTAL DOKTER -->
            <div class="col-md-6">
                <div class="card shadow-sm h-100 p-3">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-dark mb-3">
                            <i class="bi bi-hospital me-1"></i> Dokter Hewan
                        </h5>
                        <p class="text-muted small">Pilih salah satu akun dokter yang tersedia:</p>

                        <form method="POST" action="index.php">
                            <input type="hidden" name="aksi" value="login_dokter">
                            <div class="mb-4">
                                <label class="form-label small fw-semibold">Pilih Dokter</label>
                                <select name="dokter_id" class="form-select" required>
                                    <option value="">-- Pilih Dokter --</option>
                                    <?php foreach ($daftarDokter as $d): ?>
                                        <option value="<?= $d['id'] ?>">
                                            <?= htmlspecialchars($d['nama']) ?> (<?= htmlspecialchars($d['spesialisasi']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-dark w-100">Masuk sebagai Dokter</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
