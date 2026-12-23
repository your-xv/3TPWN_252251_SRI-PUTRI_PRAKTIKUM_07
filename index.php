<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Katalog Buku";
$kategoriTerpilih = (int) ($_GET["kategori"] ?? 0);
$kunci = trim($_GET["cari"] ?? "");
$urut = $_GET["urut"] ?? "judul";
if (!isset(PILIHAN_URUTAN[$urut])) {
    $urut = "judul";
}
$pesan = "";

$kategori = [];
$buku = [];
$ringkas = ["judul" => 0, "stok" => 0];

try {
    $kategori = ambilKategori($koneksi);
    $buku = ambilBuku($koneksi, $kategoriTerpilih, $kunci, $urut);
    $ringkas = ambilRingkasan($koneksi);
} catch (mysqli_sql_exception $e) {
    error_log("Katalog gagal dimuat: " . $e->getMessage());
    $pesan = "Katalog buku gagal dimuat. Coba lagi beberapa saat.";
}

require __DIR__ . "/partials/header.php";
?>
        <main class="konten">
            <h1><?= $judulHalaman ?></h1>
            <p class="ringkas">
                Menampilkan <?= count($buku) ?> dari <?= $ringkas["judul"] ?> judul
                <?php if (isset($kategori[$kategoriTerpilih])): ?>
                    pada kategori <?= htmlspecialchars($kategori[$kategoriTerpilih]) ?>
                <?php endif; ?>
                <?php if ($kunci !== ""): ?>
                    untuk kata kunci "<?= htmlspecialchars($kunci) ?>"
                <?php endif; ?>
            </p>

            <?php if (($_GET["status"] ?? "") === "tambah"): ?>
                <p class="pesan-sukses">Buku baru berhasil disimpan.</p>
            <?php endif; ?>

            <form action="index.php" method="get" class="form-urut">
                <input type="hidden" name="kategori" value="<?= $kategoriTerpilih ?>">
                <input type="hidden" name="cari" value="<?= htmlspecialchars($kunci) ?>">
                <label for="urut">Urutkan</label>
                <select id="urut" name="urut">
                    <?php foreach (PILIHAN_URUTAN as $nilai => $pilihan): ?>
                        <option value="<?= $nilai ?>" <?= $urut === $nilai ? "selected" : "" ?>>
                            <?= $pilihan["label"] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Terapkan</button>
            </form>

            <?php if ($pesan !== ""): ?>
                <p class="pesan-error"><?= $pesan ?></p>
            <?php elseif (count($buku) === 0): ?>
                <p class="ringkas">
                    <?= $kunci === "" ? "Belum ada buku pada kategori ini." : "Tidak ada buku yang cocok dengan pencarian." ?>
                </p>
            <?php else: ?>
                <table class="tabel-data">
                    <caption>Koleksi <?= NAMA_APLIKASI ?></caption>
                    <thead>
                        <tr>
                            <th scope="col">Judul</th>
                            <th scope="col">Penulis</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Tahun</th>
                            <th scope="col">Stok</th>
                            <th scope="col">Rak</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($buku as $b): ?>
                        <tr>
                            <td class="judul-buku"><?= htmlspecialchars($b["judul"]) ?></td>
                            <td><?= htmlspecialchars($b["penulis"]) ?></td>
                            <td><?= htmlspecialchars($b["kategori"]) ?></td>
                            <td><?= $b["tahun"] ?></td>
                            <td><?= $b["stok"] ?> &middot; <?= labelStok((int) $b["stok"]) ?></td>
                            <td><?= htmlspecialchars($b["rak"]) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </main>

<?php require __DIR__ . "/partials/sidebar.php"; ?>
<?php require __DIR__ . "/partials/footer.php"; ?>
