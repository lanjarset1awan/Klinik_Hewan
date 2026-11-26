import java.util.ArrayList;
import java.util.Scanner;

// ==========================================
// 1. CLASS PENGGUNA
// ==========================================
class Pengguna {
    private int idPengguna;
    private String nama;
    private String nomorTelepon;

    public Pengguna(int id, String nama, String telepon) {
        this.idPengguna = id;
        this.nama = nama;
        this.nomorTelepon = telepon;
    }

    public String getNama() {
        return nama;
    }

    public void login() {
        System.out.println("\nSelamat datang, " + nama);
    }

    public void logout() {
        System.out.println("\n" + nama + " berhasil logout.");
    }
}

// ==========================================
// 2. CLASS PEMILIK HEWAN
// ==========================================
class PemilikHewan extends Pengguna {
    private String alamat;
    private ArrayList<Hewan> daftarHewan = new ArrayList<>();

    public PemilikHewan(int id, String nama, String telepon, String alamat) {
        super(id, nama, telepon);
        this.alamat = alamat;
    }

    public void daftarHewan(Hewan hewan) {
        daftarHewan.add(hewan);
        System.out.println("Hewan berhasil didaftarkan!");
    }

    public ArrayList<Hewan> getDaftarHewan() {
        return daftarHewan;
    }

    public void buatJanji() {
        System.out.println("Permintaan pemeriksaan berhasil dibuat.");
    }
}

// ==========================================
// 3. CLASS DOKTER HEWAN
// ==========================================
class DokterHewan extends Pengguna {
    private String spesialisasi;

    public DokterHewan(int id, String nama, String telepon, String spesialisasi) {
        super(id, nama, telepon);
        this.spesialisasi = spesialisasi;
    }

    public String getSpesialisasi() {
        return spesialisasi;
    }

    public void periksaHewan(Pemeriksaan pemeriksaan, String diagnosis) {
        pemeriksaan.catatDiagnosis(diagnosis);
        pemeriksaan.selesaikanPemeriksaan();

        System.out.println("Pemeriksaan berhasil diselesaikan.");
    }

    public void buatResep(Pemeriksaan pemeriksaan, String resep) {
        pemeriksaan.catatResep(resep);

        System.out.println("Resep obat berhasil dibuat.");
    }
}

// ==========================================
// 4. CLASS HEWAN
// ==========================================
abstract class Hewan {
    private int idHewan;
    private String namaHewan;
    private int umur;

    public Hewan(int id, String nama, int umur) {
        this.idHewan = id;
        this.namaHewan = nama;
        this.umur = umur;
    }

    public String getNamaHewan() {
        return namaHewan;
    }

    public int getUmur() {
        return umur;
    }

    public abstract void tampilkanInfo();
}

// ==========================================
// 5. CLASS KUCING
// ==========================================
class Kucing extends Hewan {
    private String jenisBulu;

    public Kucing(int id, String nama, int umur, String jenisBulu) {
        super(id, nama, umur);
        this.jenisBulu = jenisBulu;
    }

    @Override
    public void tampilkanInfo() {
        System.out.println("Jenis Hewan : Kucing");
        System.out.println("Nama        : " + getNamaHewan());
        System.out.println("Umur        : " + getUmur() + " tahun");
        System.out.println("Jenis Bulu  : " + jenisBulu);
    }
}

// ==========================================
// 6. CLASS ANJING
// ==========================================
class Anjing extends Hewan {
    private String ras;

    public Anjing(int id, String nama, int umur, String ras) {
        super(id, nama, umur);
        this.ras = ras;
    }

    @Override
    public void tampilkanInfo() {
        System.out.println("Jenis Hewan : Anjing");
        System.out.println("Nama        : " + getNamaHewan());
        System.out.println("Umur        : " + getUmur() + " tahun");
        System.out.println("Ras         : " + ras);
    }
}

// ==========================================
// 7. CLASS PEMERIKSAAN
// ==========================================
class Pemeriksaan {
    private static ArrayList<Pemeriksaan> daftarPemeriksaan = new ArrayList<>();
    private static int nomorPemeriksaan = 1;

    private int idPemeriksaan;
    private String tanggal;
    private String diagnosis;
    private String resep;
    private String status;

    private PemilikHewan pemilik;
    private DokterHewan dokter;
    private Hewan hewan;
    private Pembayaran pembayaran;

    public Pemeriksaan(String tanggal, PemilikHewan pemilik, DokterHewan dokter, Hewan hewan) {
        this.idPemeriksaan = nomorPemeriksaan++;
        this.tanggal = tanggal;
        this.pemilik = pemilik;
        this.dokter = dokter;
        this.hewan = hewan;
        this.status = "Menunggu";

        this.pembayaran = new Pembayaran(Pembayaran.buatIdPembayaran(), 0);

        daftarPemeriksaan.add(this);
    }

    public static ArrayList<Pemeriksaan> getDaftarPemeriksaan() {
        return daftarPemeriksaan;
    }

    public PemilikHewan getPemilik() {
        return pemilik;
    }

    public DokterHewan getDokter() {
        return dokter;
    }

    public Hewan getHewan() {
        return hewan;
    }

    public Pembayaran getPembayaran() {
        return pembayaran;
    }

    public void setPembayaran(Pembayaran pembayaran) {
        this.pembayaran = pembayaran;
    }

    public String getStatus() {
        return status;
    }

    public String getTanggal() {
        return tanggal;
    }

    public String getDiagnosis() {
        return diagnosis;
    }

    public String getResep() {
        return resep;
    }

    public void catatDiagnosis(String diagnosis) {
        this.diagnosis = diagnosis;
    }

    public void catatResep(String resep) {
        this.resep = resep;
    }

    public void selesaikanPemeriksaan() {
        status = "Selesai";
    }

    public void buatRekamMedis() {
        System.out.println("\n===== REKAM MEDIS =====");
        System.out.println("ID Pemeriksaan : " + idPemeriksaan);
        System.out.println("Tanggal        : " + tanggal);
        System.out.println("Pemilik        : " + pemilik.getNama());
        System.out.println("Dokter         : " + dokter.getNama());
        System.out.println("Hewan          : " + hewan.getNamaHewan());
        System.out.println("Diagnosis      : " + diagnosis);
        System.out.println("Resep          : " + resep);
        System.out.println("Status         : " + status);
    }
}

// ==========================================
// 8. CLASS PEMBAYARAN (INDUK)
// ==========================================
class Pembayaran {
    private static int nomorPembayaran = 1;
    private int idPembayaran;
    private double totalBiaya;
    private String status;

    public Pembayaran(int id, double biaya) {
        this.idPembayaran = id;
        this.totalBiaya = biaya;
        this.status = "Belum Lunas";
    }

    public static int buatIdPembayaran() {
        return nomorPembayaran++;
    }

    public int getIdPembayaran() {
        return idPembayaran;
    }

    public double getTotalBiaya() {
        return totalBiaya;
    }

    public String getStatus() {
        return status;
    }

    public void setTotalBiaya(double biaya) {
        this.totalBiaya = biaya;
    }

    public void setStatus(String status) {
        this.status = status;
    }

    public void hitungBiaya() {
        System.out.println("Total Biaya: Rp" + totalBiaya);
    }

    public void prosesPembayaran() {
        System.out.println("Silakan pilih metode pembayaran.");
    }
}

// ==========================================
// 9. CLASS PEMBAYARAN TUNAI
// ==========================================
class PembayaranTunai extends Pembayaran {
    private double uangDiterima;

    public PembayaranTunai(int id, double biaya, double uangDiterima) {
        super(id, biaya);
        this.uangDiterima = uangDiterima;
    }

    @Override
    public void prosesPembayaran() {
        System.out.println("\n===== PEMBAYARAN TUNAI =====");
        System.out.println("Total Biaya  : Rp" + getTotalBiaya());
        System.out.println("Uang Diterima: Rp" + uangDiterima);

        if (uangDiterima >= getTotalBiaya()) {
            double kembalian = uangDiterima - getTotalBiaya();

            setStatus("Lunas");

            System.out.println("Kembalian    : Rp" + kembalian);
            System.out.println("Pembayaran tunai berhasil!");
        } else {
            double kekurangan = getTotalBiaya() - uangDiterima;

            System.out.println("Uang kurang  : Rp" + kekurangan);
            System.out.println("Pembayaran gagal. Uang tidak mencukupi.");
        }
    }
}

// ==========================================
// 10. CLASS PEMBAYARAN TRANSFER
// ==========================================
class PembayaranTransfer extends Pembayaran {
    private String namaBank;

    public PembayaranTransfer(int id, double biaya,
                              String namaBank) {
        super(id, biaya);
        this.namaBank = namaBank;
    }

    @Override
    public void prosesPembayaran() {
        System.out.println("\n===== PEMBAYARAN TRANSFER =====");
        System.out.println("Bank         : " + namaBank);
        System.out.println("Total Transfer: Rp" + getTotalBiaya());

        System.out.println("\nSilakan transfer ke rekening klinik.");
        System.out.println("Bank Tujuan  : BCA");
        System.out.println("No. Rekening : 1234567890");
        System.out.println("Atas Nama    : Klinik Hewan");

        System.out.print("\nApakah transfer sudah dilakukan? (y/n): ");
        String konfirmasi = Main.input.nextLine();

        if (konfirmasi.equalsIgnoreCase("y")) {
            setStatus("Lunas");
            System.out.println("Pembayaran transfer berhasil dikonfirmasi!");
        } else {
            System.out.println("Pembayaran belum dikonfirmasi.");
        }
    }
}

// ==========================================
// MAIN PROGRAM
// ==========================================
public class Main {

    static Scanner input = new Scanner(System.in);

    static ArrayList<PemilikHewan> daftarPemilik = new ArrayList<>();

    static ArrayList<DokterHewan> daftarDokter = new ArrayList<>();

    static int nomorPemilik = 1;

    // ======================================
    // MENU UTAMA
    // ======================================
    public static void main(String[] args) {

        daftarDokter.add(new DokterHewan(1, "Dr. Budi", "0811111111", "Hewan Kecil"));

        daftarDokter.add(new DokterHewan(2, "Dr. Sinta", "0822222222", "Bedah Hewan"));

        daftarDokter.add(new DokterHewan(3, "Dr. Andi", "0833333333", "Penyakit Dalam"));

        boolean berjalan = true;

        while (berjalan) {

            System.out.println("\n================================");
            System.out.println("       SISTEM KLINIK HEWAN");
            System.out.println("================================");
            System.out.println("1. Login sebagai Pemilik Hewan");
            System.out.println("2. Login sebagai Dokter Hewan");
            System.out.println("0. Keluar Program");
            System.out.print("Pilih menu: ");

            int pilihan = Integer.parseInt(input.nextLine());

            switch (pilihan) {
                case 1:
                    loginPemilik();
                    break;
                case 2:
                    loginDokter();
                    break;
                case 0:
                    berjalan = false;
                    System.out.println("Program selesai. Terima kasih!");
                    break;
                default:
                    System.out.println("Pilihan tidak valid.");
            }
        }

        input.close();
    }

    // ======================================
    // LOGIN PEMILIK
    // ======================================
    static void loginPemilik() {

        System.out.println("\n=== LOGIN PEMILIK HEWAN ===");

        PemilikHewan pemilik = null;

        System.out.print("Masukkan nama pemilik: ");
        String nama = input.nextLine();

        for (PemilikHewan p : daftarPemilik) {
            if (p.getNama().equalsIgnoreCase(nama)) {
                pemilik = p;
                break;
            }
        }

        if (pemilik == null) {

            System.out.println("Pemilik belum terdaftar.");
            System.out.print("Masukkan nomor telepon: ");
            String telepon = input.nextLine();

            System.out.print("Masukkan alamat: ");
            String alamat = input.nextLine();

            pemilik = new PemilikHewan(nomorPemilik++, nama, telepon, alamat);

            daftarPemilik.add(pemilik);

            System.out.println("Registrasi berhasil!");
        }

        pemilik.login();

        boolean aktif = true;

        while (aktif) {

            System.out.println("\n=== MENU PEMILIK HEWAN ===");
            System.out.println("1. Daftarkan Hewan");
            System.out.println("2. Lihat Daftar Hewan");
            System.out.println("3. Buat Janji Pemeriksaan");
            System.out.println("4. Lihat Hasil Pemeriksaan");
            System.out.println("5. Pembayaran");
            System.out.println("0. Logout / Ganti Pengguna");
            System.out.print("Pilih menu: ");

            int pilih = Integer.parseInt(input.nextLine());

            switch (pilih) {
                case 1:
                    daftarkanHewan(pemilik);
                    break;
                case 2:
                    lihatHewan(pemilik);
                    break;
                case 3:
                    buatJanji(pemilik);
                    break;
                case 4:
                    lihatHasil(pemilik);
                    break;
                case 5:
                    lakukanPembayaran(pemilik);
                    break;
                case 0:
                    pemilik.logout();
                    aktif = false;
                    break;
                default:
                    System.out.println("Pilihan tidak valid.");
            }
        }
    }

    // ======================================
    // MENDAFTARKAN HEWAN
    // ======================================
    static void daftarkanHewan(PemilikHewan pemilik) {

        System.out.println("\n=== DAFTAR HEWAN ===");
        System.out.println("1. Kucing");
        System.out.println("2. Anjing");
        System.out.print("Pilih jenis hewan: ");

        int pilih = Integer.parseInt(input.nextLine());

        System.out.print("Nama hewan: ");
        String nama = input.nextLine();

        System.out.print("Umur hewan: ");
        int umur = Integer.parseInt(input.nextLine());

        Hewan hewan;

        if (pilih == 1) {
            System.out.print("Jenis bulu: ");
            String bulu = input.nextLine();

            hewan = new Kucing(1, nama, umur, bulu);

        } else if (pilih == 2) {
            System.out.print("Ras anjing: ");
            String ras = input.nextLine();

            hewan = new Anjing(2, nama, umur, ras);

        } else {
            System.out.println("Pilihan tidak valid.");
            return;
        }

        pemilik.daftarHewan(hewan);
    }

    // ======================================
    // MELIHAT DAFTAR HEWAN
    // ======================================
    static void lihatHewan(PemilikHewan pemilik) {

        System.out.println("\n=== DAFTAR HEWAN ===");

        ArrayList<Hewan> hewan = pemilik.getDaftarHewan();

        if (hewan.isEmpty()) {
            System.out.println("Belum ada hewan terdaftar.");
            return;
        }

        for (int i = 0; i < hewan.size(); i++) {
            System.out.println("\nNomor: " + (i + 1));
            hewan.get(i).tampilkanInfo();
        }
    }

    // ======================================
    // MEMBUAT JANJI PEMERIKSAAN
    // ======================================
    static void buatJanji(PemilikHewan pemilik) {

        ArrayList<Hewan> hewan = pemilik.getDaftarHewan();

        if (hewan.isEmpty()) {
            System.out.println("Daftarkan hewan terlebih dahulu.");
            return;
        }

        System.out.println("\n=== PILIH HEWAN ===");

        for (int i = 0; i < hewan.size(); i++) {
            System.out.println((i + 1) + ". "
                    + hewan.get(i).getNamaHewan());
        }

        System.out.print("Pilih hewan: ");
        int pilihHewan = Integer.parseInt(input.nextLine());

        if (pilihHewan < 1 || pilihHewan > hewan.size()) {
            System.out.println("Pilihan tidak valid.");
            return;
        }

        System.out.println("\n=== DAFTAR DOKTER ===");

        for (int i = 0; i < daftarDokter.size(); i++) {
            DokterHewan d = daftarDokter.get(i);

            System.out.println((i + 1) + ". " + d.getNama() + " - " + d.getSpesialisasi());
        }

        System.out.print("Pilih dokter: ");
        int pilihDokter = Integer.parseInt(input.nextLine());

        if (pilihDokter < 1 || pilihDokter > daftarDokter.size()) {
            System.out.println("Pilihan tidak valid.");
            return;
        }

        System.out.print("Tanggal pemeriksaan: ");
        String tanggal = input.nextLine();

        Hewan hewanDipilih = hewan.get(pilihHewan - 1);
        DokterHewan dokterDipilih = daftarDokter.get(pilihDokter - 1);

        Pemeriksaan pemeriksaan = new Pemeriksaan(
                tanggal, pemilik, dokterDipilih, hewanDipilih);

        pemilik.buatJanji();

        System.out.println("Dokter: " + dokterDipilih.getNama());
        System.out.println("Status: Menunggu pemeriksaan.");
    }

    // ======================================
    // MELIHAT HASIL PEMERIKSAAN
    // ======================================
    static void lihatHasil(PemilikHewan pemilik) {

        System.out.println("\n=== HASIL PEMERIKSAAN ===");

        boolean ditemukan = false;

        for (Pemeriksaan p : Pemeriksaan.getDaftarPemeriksaan()) {

            if (p.getPemilik() == pemilik) {
                ditemukan = true;
                p.buatRekamMedis();

                if (p.getStatus().equals("Selesai")) {
                    p.getPembayaran().hitungBiaya();

                    System.out.println("Status Pembayaran: " + p.getPembayaran().getStatus());
                }
            }
        }

        if (!ditemukan) {
            System.out.println("Belum ada pemeriksaan.");
        }
    }

    // ======================================
    // MELAKUKAN PEMBAYARAN
    // ======================================
    static void lakukanPembayaran(PemilikHewan pemilik) {

        System.out.println("\n=== PEMBAYARAN ===");

        ArrayList<Pemeriksaan> belumLunas = new ArrayList<>();

        for (Pemeriksaan p : Pemeriksaan.getDaftarPemeriksaan()) {
            if (p.getPemilik() == pemilik &&
                    p.getStatus().equals("Selesai") &&
                    p.getPembayaran().getStatus().equals("Belum Lunas")) {
                belumLunas.add(p);
            }
        }

        if (belumLunas.isEmpty()) {
            System.out.println("Tidak ada tagihan pemeriksaan yang perlu dibayar.");
            return;
        }

        System.out.println("\n=== PILIH TAGIHAN PEMERIKSAAN ===");
        for (int i = 0; i < belumLunas.size(); i++) {
            Pemeriksaan p = belumLunas.get(i);
            System.out.println((i + 1) + ". Hewan: " + p.getHewan().getNamaHewan()
                    + " | Tanggal: " + p.getTanggal()
                    + " | Dokter: " + p.getDokter().getNama()
                    + " | Total Biaya: Rp" + p.getPembayaran().getTotalBiaya());
        }
        System.out.println("0. Kembali ke Menu");
        System.out.print("Pilih tagihan yang ingin dibayar: ");

        int pilih = Integer.parseInt(input.nextLine());

        if (pilih == 0) {
            return;
        }

        if (pilih < 1 || pilih > belumLunas.size()) {
            System.out.println("Pilihan tidak valid.");
            return;
        }

        Pemeriksaan p = belumLunas.get(pilih - 1);

        System.out.println("\n=== DETAIL PEMERIKSAAN ===");
        System.out.println("Hewan       : " + p.getHewan().getNamaHewan());
        System.out.println("Dokter      : " + p.getDokter().getNama());
        System.out.println("Diagnosis   : " + p.getDiagnosis());
        System.out.println("Resep       : " + p.getResep());
        p.getPembayaran().hitungBiaya();

        System.out.println("\nPilih Metode Pembayaran:");
        System.out.println("1. Tunai");
        System.out.println("2. Transfer");
        System.out.print("Pilihan: ");

        int metode = Integer.parseInt(input.nextLine());

        int id = p.getPembayaran().getIdPembayaran();
        double biaya = p.getPembayaran().getTotalBiaya();

        if (metode == 1) {

            System.out.print("Masukkan uang diterima: Rp");
            double uang = Double.parseDouble(input.nextLine());

            PembayaranTunai tunai = new PembayaranTunai(id, biaya, uang);

            p.setPembayaran(tunai);

            p.getPembayaran().prosesPembayaran();

        } else if (metode == 2) {

            System.out.print("Masukkan nama bank: ");
            String bank = input.nextLine();

            PembayaranTransfer transfer = new PembayaranTransfer(id, biaya, bank);

            p.setPembayaran(transfer);

            p.getPembayaran().prosesPembayaran();

        } else {
            System.out.println("Metode pembayaran tidak valid.");
            return;
        }

        System.out.println("Status Pembayaran: "
                + p.getPembayaran().getStatus());
    }

    // ======================================
    // LOGIN DOKTER
    // ======================================
    static void loginDokter() {

        System.out.println("\n=== LOGIN DOKTER HEWAN ===");

        System.out.println("Pilih akun dokter:");

        for (int i = 0; i < daftarDokter.size(); i++) {
            System.out.println((i + 1) + ". "
                    + daftarDokter.get(i).getNama());
        }

        System.out.print("Pilihan: ");
        int pilih = Integer.parseInt(input.nextLine());

        if (pilih < 1 || pilih > daftarDokter.size()) {
            System.out.println("Pilihan tidak valid.");
            return;
        }

        DokterHewan dokter = daftarDokter.get(pilih - 1);

        dokter.login();

        boolean aktif = true;

        while (aktif) {

            System.out.println("\n=== MENU DOKTER HEWAN ===");
            System.out.println("1. Lihat Permintaan Pemeriksaan");
            System.out.println("2. Periksa Hewan");
            System.out.println("3. Lihat Semua Rekam Medis");
            System.out.println("0. Logout / Ganti Pengguna");
            System.out.print("Pilih menu: ");

            int menu = Integer.parseInt(input.nextLine());

            switch (menu) {
                case 1:
                    lihatPermintaan(dokter);
                    break;
                case 2:
                    prosesPemeriksaan(dokter);
                    break;
                case 3:
                    lihatSemuaRekamMedis(dokter);
                    break;
                case 0:
                    dokter.logout();
                    aktif = false;
                    break;
                default:
                    System.out.println("Pilihan tidak valid.");
            }
        }
    }

    // ======================================
    // MELIHAT PERMINTAAN PEMERIKSAAN
    // ======================================
    static void lihatPermintaan(DokterHewan dokter) {

        System.out.println("\n=== PERMINTAAN PEMERIKSAAN ===");

        boolean ditemukan = false;

        for (Pemeriksaan p : Pemeriksaan.getDaftarPemeriksaan()) {

            if (p.getDokter() == dokter) {

                ditemukan = true;

                System.out.println("\nPemilik : "
                        + p.getPemilik().getNama());

                System.out.println("Hewan   : "
                        + p.getHewan().getNamaHewan());

                System.out.println("Tanggal : "
                        + p.getTanggal());

                System.out.println("Status  : "
                        + p.getStatus());
            }
        }

        if (!ditemukan) {
            System.out.println("Belum ada permintaan pemeriksaan.");
        }
    }

    // ======================================
    // MEMPROSES PEMERIKSAAN
    // ======================================
    static void prosesPemeriksaan(DokterHewan dokter) {

        ArrayList<Pemeriksaan> daftar = Pemeriksaan.getDaftarPemeriksaan();

        ArrayList<Pemeriksaan> menunggu = new ArrayList<>();

        System.out.println("\n=== PILIH PEMERIKSAAN ===");

        for (Pemeriksaan p : daftar) {

            if (p.getDokter() == dokter &&
                    p.getStatus().equals("Menunggu")) {

                menunggu.add(p);

                System.out.println(menunggu.size() + ". "
                        + p.getHewan().getNamaHewan()
                        + " | Pemilik: " + p.getPemilik().getNama());
            }
        }

        if (menunggu.isEmpty()) {
            System.out.println("Tidak ada pemeriksaan yang menunggu.");
            return;
        }

        System.out.print("Pilih pemeriksaan: ");
        int pilih = Integer.parseInt(input.nextLine());

        if (pilih < 1 || pilih > menunggu.size()) {
            System.out.println("Pilihan tidak valid.");
            return;
        }

        Pemeriksaan pemeriksaan = menunggu.get(pilih - 1);

        System.out.println("\n=== DATA HEWAN ===");
        pemeriksaan.getHewan().tampilkanInfo();

        System.out.println("\nPemilik: "
                + pemeriksaan.getPemilik().getNama());

        System.out.print("\nMasukkan diagnosis: ");
        String diagnosis = input.nextLine();

        System.out.print("Resep obat: ");
        String resep = input.nextLine();

        System.out.print("Total biaya pemeriksaan (Rp): ");
        double biaya = Double.parseDouble(input.nextLine());

        if (biaya < 0) {
            System.out.println("Biaya tidak boleh negatif.");
            return;
        }

        dokter.periksaHewan(pemeriksaan, diagnosis);

        dokter.buatResep(pemeriksaan, resep);

        pemeriksaan.getPembayaran().setTotalBiaya(biaya);

        pemeriksaan.buatRekamMedis();

        System.out.println("\n===== INFORMASI PEMBAYARAN =====");
        pemeriksaan.getPembayaran().hitungBiaya();
    }

    // ======================================
    // MELIHAT SEMUA REKAM MEDIS DOKTER
    // ======================================
    static void lihatSemuaRekamMedis(DokterHewan dokter) {

        System.out.println("\n=== REKAM MEDIS ===");

        boolean ditemukan = false;

        for (Pemeriksaan p : Pemeriksaan.getDaftarPemeriksaan()) {

            if (p.getDokter() == dokter &&
                    p.getStatus().equals("Selesai")) {

                ditemukan = true;

                p.buatRekamMedis();
                p.getPembayaran().hitungBiaya();

                System.out.println("Status Pembayaran: "
                        + p.getPembayaran().getStatus());
            }
        }

        if (!ditemukan) {
            System.out.println("Belum ada rekam medis selesai.");
        }
    }
}
