<?php
// buat-hash.php - jalankan sekali, salin SQL hasilnya, lalu HAPUS berkas ini
$hash = password_hash("admin123", PASSWORD_DEFAULT);

echo "<pre>INSERT INTO pengguna (username, nama, sandi, peran)
VALUES ('admin', 'Idris', '" . $hash . "', 'admin');</pre>";
