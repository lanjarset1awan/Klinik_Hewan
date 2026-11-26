<?php
// classes.php - Definisi Seluruh Class 100% Sesuai Class Diagram & Kode Java

// ==========================================
// 1. CLASS PENGGUNA
// ==========================================
class Pengguna
{
    private int $idPengguna;
    private string $nama;
    private string $nomorTelepon;

    public function __construct(int $id, string $nama, string $telepon)
    {
        $this->idPengguna   = $id;
        $this->nama         = $nama;
        $this->nomorTelepon = $telepon;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function login(): void
    {
        // kosong dulu
    }

    public function logout(): void
    {
        // kosong dulu
    }
}

// ==========================================
// 2. CLASS PEMILIK HEWAN
// ==========================================
class PemilikHewan extends Pengguna
{
    private string $alamat;
    /** @var Hewan[] */
    private array $daftarHewan = [];

    public function __construct(int $id, string $nama, string $telepon, string $alamat)
    {
        parent::__construct($id, $nama, $telepon);
        $this->alamat = $alamat;
    }

    public function daftarHewan(Hewan $hewan): void
    {
        $this->daftarHewan[] = $hewan;
    }

    /** @return Hewan[] */
    public function getDaftarHewan(): array
    {
        return $this->daftarHewan;
    }

    public function buatJanji(): void
    {
        // Sesuai kode Java: System.out.println("Permintaan pemeriksaan berhasil dibuat.");
    }
}

// ==========================================
// 3. CLASS DOKTER HEWAN
// ==========================================
class DokterHewan extends Pengguna
{
    private string $spesialisasi;

    public function __construct(int $id, string $nama, string $telepon, string $spesialisasi)
    {
        parent::__construct($id, $nama, $telepon);
        $this->spesialisasi = $spesialisasi;
    }

    public function getSpesialisasi(): string
    {
        return $this->spesialisasi;
    }

    public function periksaHewan(Pemeriksaan $pemeriksaan, string $diagnosis): void
    {
        $pemeriksaan->catatDiagnosis($diagnosis);
        $pemeriksaan->selesaikanPemeriksaan();
    }

    public function buatResep(Pemeriksaan $pemeriksaan, string $resep): void
    {
        $pemeriksaan->catatResep($resep);
    }
}

// ==========================================
// 4. CLASS HEWAN (ABSTRACT CLASS)
// ==========================================
abstract class Hewan
{
    private int $idHewan;
    private string $namaHewan;
    private int $umur;

    public function __construct(int $id, string $nama, int $umur)
    {
        $this->idHewan   = $id;
        $this->namaHewan = $nama;
        $this->umur      = $umur;
    }

    public function getNamaHewan(): string
    {
        return $this->namaHewan;
    }

    public function getUmur(): int
    {
        return $this->umur;
    }

    abstract public function tampilkanInfo(): void;
}

// ==========================================
// 5. CLASS KUCING
// ==========================================
class Kucing extends Hewan
{
    private string $jenisBulu;

    public function __construct(int $id, string $nama, int $umur, string $jenisBulu)
    {
        parent::__construct($id, $nama, $umur);
        $this->jenisBulu = $jenisBulu;
    }

    public function tampilkanInfo(): void
    {
        echo "🐱 <strong>" . htmlspecialchars($this->getNamaHewan()) . "</strong> (Kucing, " . $this->getUmur() . " thn)";
    }
}

// ==========================================
// 6. CLASS ANJING
// ==========================================
class Anjing extends Hewan
{
    private string $ras;

    public function __construct(int $id, string $nama, int $umur, string $ras)
    {
        parent::__construct($id, $nama, $umur);
        $this->ras = $ras;
    }

    public function tampilkanInfo(): void
    {
        echo "🐶 <strong>" . htmlspecialchars($this->getNamaHewan()) . "</strong> (Anjing, " . $this->getUmur() . " thn)";
    }
}

// ==========================================
// 7. CLASS PEMERIKSAAN
// ==========================================
class Pemeriksaan
{
    /** @var Pemeriksaan[] */
    private static array $daftarPemeriksaan = [];
    private static int $nomorPemeriksaan = 1;

    private int $idPemeriksaan;
    private string $tanggal;
    private ?string $diagnosis = null;
    private ?string $resep = null;
    private string $status;

    private PemilikHewan $pemilik;
    private DokterHewan $dokter;
    private Hewan $hewan;
    private Pembayaran $pembayaran;

    public function __construct(string $tanggal, PemilikHewan $pemilik, DokterHewan $dokter, Hewan $hewan)
    {
        $this->idPemeriksaan = self::$nomorPemeriksaan++;
        $this->tanggal       = $tanggal;
        $this->pemilik       = $pemilik;
        $this->dokter        = $dokter;
        $this->hewan         = $hewan;
        $this->status        = "Menunggu";

        $this->pembayaran = new Pembayaran(Pembayaran::buatIdPembayaran(), 0);

        self::$daftarPemeriksaan[] = $this;
    }

    public static function getDaftarPemeriksaan(): array
    {
        return self::$daftarPemeriksaan;
    }

    public function getPemilik(): PemilikHewan
    {
        return $this->pemilik;
    }

    public function getDokter(): DokterHewan
    {
        return $this->dokter;
    }

    public function getHewan(): Hewan
    {
        return $this->hewan;
    }

    public function getPembayaran(): Pembayaran
    {
        return $this->pembayaran;
    }

    public function setPembayaran(Pembayaran $pembayaran): void
    {
        $this->pembayaran = $pembayaran;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getTanggal(): string
    {
        return $this->tanggal;
    }

    public function getDiagnosis(): ?string
    {
        return $this->diagnosis;
    }

    public function getResep(): ?string
    {
        return $this->resep;
    }

    public function catatDiagnosis(string $diagnosis): void
    {
        $this->diagnosis = $diagnosis;
    }

    public function catatResep(string $resep): void
    {
        $this->resep = $resep;
    }

    public function selesaikanPemeriksaan(): void
    {
        $this->status = "Selesai";
    }

    public function buatRekamMedis(): void
    {
        echo "\n===== REKAM MEDIS =====\n";
        echo "ID Pemeriksaan : " . $this->idPemeriksaan . "\n";
        echo "Tanggal        : " . $this->tanggal . "\n";
        echo "Pemilik        : " . $this->pemilik->getNama() . "\n";
        echo "Dokter         : " . $this->dokter->getNama() . "\n";
        echo "Hewan          : " . $this->hewan->getNamaHewan() . "\n";
        echo "Diagnosis      : " . ($this->diagnosis ?? "null") . "\n";
        echo "Resep          : " . ($this->resep ?? "null") . "\n";
        echo "Status         : " . $this->status . "\n";
    }
}

// ==========================================
// 8. CLASS PEMBAYARAN (INDUK)
// ==========================================
class Pembayaran
{
    private static int $nomorPembayaran = 1;

    private int $idPembayaran;
    private float $totalBiaya;
    private string $status;

    public function __construct(int $id, float $biaya)
    {
        $this->idPembayaran = $id;
        $this->totalBiaya   = $biaya;
        $this->status       = "Belum Lunas";
    }

    public static function buatIdPembayaran(): int
    {
        return self::$nomorPembayaran++;
    }

    public function getIdPembayaran(): int
    {
        return $this->idPembayaran;
    }

    public function getTotalBiaya(): float
    {
        return $this->totalBiaya;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setTotalBiaya(float $biaya): void
    {
        $this->totalBiaya = $biaya;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function hitungBiaya(): void
    {
        echo "Total Biaya: Rp" . $this->totalBiaya . "\n";
    }

    public function prosesPembayaran(): void
    {
        echo "Silakan pilih metode pembayaran.\n";
    }
}

// ==========================================
// 9. CLASS PEMBAYARAN TUNAI
// ==========================================
class PembayaranTunai extends Pembayaran
{
    private float $uangDiterima;

    public function __construct(int $id, float $biaya, float $uangDiterima)
    {
        parent::__construct($id, $biaya);
        $this->uangDiterima = $uangDiterima;
    }

    public function prosesPembayaran(): void
    {
        echo "\n===== PEMBAYARAN TUNAI =====\n";
        echo "Total Biaya  : Rp" . $this->getTotalBiaya() . "\n";
        echo "Uang Diterima: Rp" . $this->uangDiterima . "\n";

        if ($this->uangDiterima >= $this->getTotalBiaya()) {
            $kembalian = $this->uangDiterima - $this->getTotalBiaya();
            $this->setStatus("Lunas");
            echo "Kembalian    : Rp" . $kembalian . "\n";
            echo "Pembayaran tunai berhasil!\n";
        } else {
            $kekurangan = $this->getTotalBiaya() - $this->uangDiterima;
            echo "Uang kurang  : Rp" . $kekurangan . "\n";
            echo "Pembayaran gagal. Uang tidak mencukupi.\n";
        }
    }
}

// ==========================================
// 10. CLASS PEMBAYARAN TRANSFER
// ==========================================
class PembayaranTransfer extends Pembayaran
{
    private string $namaBank;

    public function __construct(int $id, float $biaya, string $namaBank)
    {
        parent::__construct($id, $biaya);
        $this->namaBank = $namaBank;
    }

    public function prosesPembayaran(): void
    {
        echo "\n===== PEMBAYARAN TRANSFER =====\n";
        echo "Bank         : " . $this->namaBank . "\n";
        echo "Total Transfer: Rp" . $this->getTotalBiaya() . "\n";

        echo "\nSilakan transfer ke rekening klinik.\n";
        echo "Bank Tujuan  : BCA\n";
        echo "No. Rekening : 1234567890\n";
        echo "Atas Nama    : Klinik Hewan\n";

        $this->setStatus("Lunas");
        echo "Pembayaran transfer berhasil dikonfirmasi!\n";
    }
}
