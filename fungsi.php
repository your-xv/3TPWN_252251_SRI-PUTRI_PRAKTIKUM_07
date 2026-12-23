<?php
const NAMA_APLIKASI = "Perpus Mini";

// Tugas 2: pilihan urutan. ORDER BY hanya diambil dari daftar ini.
const PILIHAN_URUTAN = [
    "judul" => ["label" => "Judul", "sql" => "b.judul"],
    "tahun" => ["label" => "Tahun terbaru", "sql" => "b.tahun DESC, b.judul"],
    "stok"  => ["label" => "Stok tersedikit", "sql" => "b.stok ASC, b.judul"],
];

function labelStok(int $stok): string
{
    if ($stok === 0) {
        return "Habis";
    }

    if ($stok <= 2) {
        return "Menipis";
    }

    return "Tersedia";
}

function tanggalServer(): string
{
    date_default_timezone_set("Asia/Makassar");

    return date("d-m-Y");
}

function ambilKategori(mysqli $koneksi): array
{
    $hasil = mysqli_query($koneksi, "SELECT id, nama FROM kategori ORDER BY nama");

    $daftar = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[$baris["id"]] = $baris["nama"];
    }

    return $daftar;
}

function ambilBuku(mysqli $koneksi, int $kategoriId = 0, string $kunci = "", string $urut = "judul"): array
{
    $pola = "%" . $kunci . "%";
    $urutan = PILIHAN_URUTAN[$urut]["sql"] ?? PILIHAN_URUTAN["judul"]["sql"];

    $sql = "SELECT b.id, b.judul, b.penulis, b.tahun, b.stok, b.rak, k.nama AS kategori
            FROM buku2 b
            JOIN kategori k ON k.id = b.kategori_id
            WHERE (? = 0 OR b.kategori_id = ?)
              AND (b.judul LIKE ? OR b.penulis LIKE ?)
            ORDER BY " . $urutan;

    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "iiss", $kategoriId, $kategoriId, $pola, $pola);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);

    $daftar = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    return $daftar;
}

function ambilRingkasan(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS judul, COALESCE(SUM(stok), 0) AS stok FROM buku2"
    );

    return mysqli_fetch_assoc($hasil);
}


// Tugas 3: LEFT JOIN agar kategori tanpa buku tetap tampil dengan jumlah 0
function ambilJumlahPerKategori(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT k.id, k.nama, COUNT(b.id) AS jumlah
         FROM kategori k
         LEFT JOIN buku2 b ON b.kategori_id = k.id
         GROUP BY k.id, k.nama
         ORDER BY k.nama"
    );

    $daftar = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    return $daftar;
}