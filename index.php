<?php
// 1. Ambil nilai parameter 'page' dari URL, jika tidak ada, default
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=2">
    <title>Daftar Buku tamu digital</title>
</head>
<body>
    <header>
        <h1>Tugas website sederhana</h1>
        <nav>
            <!-- 1. parameter ?page= menentukan halaman apa yang dimuat -->
             <a href="index.php?page=home" class="<?php echo ($page === 'home') ? 'aktif' : ''; ?>">Daftar Tamu</a>
             <a href="index.php?page=isi_tamu" class="<?php echo ($page === 'isi_tamu') ? 'aktif' : ''; ?>">Isi Buku Tamu</a>
             <a href="index.php?page=tentang" class="<?php echo ($page === 'tentang') ? 'aktif' : ''; ?>">Tentang</a>
             <a href="index.php?page=kontak" class="<?php echo ($page === 'kontak') ? 'aktif' : ''; ?>">Kontak</a>
             <a href="index.php?page=pesan" class="<?php echo ($page === 'pesan') ? 'aktif' : ''; ?>">Pesan</a>
        </nav>
    </header>
    <main>
        <?php
        include "koneksi.php";
        // 2. Daftar halaman yang diizinkan
        $allowed_pages = ['home', 'isi_tamu', 'edit_tamu', 'detail', 'tentang', 'kontak', 'pesan'];
        // 3. cek apakah halaman yang diminta ada di folder page
        if (in_array($page, $allowed_pages) && file_exists("page/$page.php")) {
            include "page/$page.php";
        } else {
            include "page/404.php"; // Halaman 404 jika halaman tidak ditemukan
        }
        ?>
    </main>
    <footer>
        <p>&copy;  Daftar Buku Tamu Digital Lufi Web. All rights reserved.</p>
    </footer>
</body>
</html>