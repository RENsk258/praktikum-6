<?php
// ===================================================
// FUNGSI SESSION
// ===================================================

// Pindah ke halaman lain, lalu hentikan skrip
function pindahKe(string $alamat): void
{
    header("Location: $alamat");
    exit;
}

// Menyimpan pesan sekali tampil (flash message)
function aturFlash(string $pesan, string $jenis = "sukses"): void
{
    $_SESSION["flash"] = ["pesan" => $pesan, "jenis" => $jenis];
}

// Mengambil pesan sekali tampil, lalu menghapusnya
function ambilFlash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

// Halaman yang memanggil fungsi ini hanya bisa dibuka setelah login
function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        aturFlash("Silakan login terlebih dahulu.", "gagal");
        pindahKe("login.php");
    }
}

// Menghitung jumlah seluruh barang di keranjang
function jumlahDiKeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}

// ===================================================
// FUNGSI TAMPILAN & PERHITUNGAN
// ===================================================

// Mengamankan teks sebelum dicetak ke HTML (mencegah XSS)
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

// Menghitung harga satuan setelah diskon produk (%)
function hargaSetelahDiskon(int|float $harga, int|float $diskon): int|float
{
    return $harga - ($harga * $diskon / 100);
}

// Menghitung potongan diskon total belanja
function diskonBelanja(int|float $totalBelanja): int|float
{
    if ($totalBelanja >= 500000) {
        return $totalBelanja * 0.10; // Diskon 10% jika belanja >= 500.000
    }
    if ($totalBelanja >= 200000) {
        return $totalBelanja * 0.05; // Diskon 5% jika belanja >= 200.000
    }
    return 0;
}

// Memformat angka menjadi format mata uang Rupiah
function formatRupiah(int|float $angka): string
{
    return "Rp " . number_format($angka, 0, ",", ".");
}