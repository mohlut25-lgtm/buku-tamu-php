<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$pesan_status = "";
$daftar_tujuan = ['Belajar', 'Ngoding', 'Riset', 'Konsultasi', 'Lainnya'];

// 1. Proses UPDATE jika tombol Simpan Perubahan ditekan
if (isset($_POST['update'])) {
    $nama   = trim($_POST['nama']);
    $email  = trim($_POST['email']);
    $asal   = trim($_POST['asal']);
    $tujuan = isset($_POST['tujuan']) ? trim($_POST['tujuan']) : '';
    $pesan  = trim($_POST['pesan']);

    if ($nama === '' || $email === '' || $asal === '' || $tujuan === '' || $pesan === '') {
        $pesan_status = "<p class='alert-error'>Semua kolom wajib diisi!</p>";
    } elseif (!in_array($tujuan, $daftar_tujuan)) {
        $pesan_status = "<p class='alert-error'>Tujuan tidak valid!</p>";
    } else {
        $stmt = mysqli_prepare($koneksi, "UPDATE tamu SET nama = ?, email = ?, asal = ?, tujuan = ?, pesan = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssssi", $nama, $email, $asal, $tujuan, $pesan, $id);

        if (mysqli_stmt_execute($stmt)) {
            $pesan_status = "<p class='alert-success'>Data tamu berhasil diperbarui! <a href='index.php?page=home'>Kembali ke Daftar Tamu</a></p>";
        } else {
            $pesan_status = "<p class='alert-error'>Gagal memperbarui data: " . mysqli_error($koneksi) . "</p>";
        }
        mysqli_stmt_close($stmt);
    }
}

// 2. Ambil data tamu dari database berdasarkan id
$stmt = mysqli_prepare($koneksi, "SELECT * FROM tamu WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tamu = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
?>

<?php if ($tamu): ?>
    <h2>Edit Data Tamu</h2>
    <?php echo $pesan_status; ?>

    <form method="POST" action="index.php?page=edit_tamu&id=<?php echo $tamu['id']; ?>" class="form-tamu">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required value="<?php echo htmlspecialchars($tamu['nama']); ?>">

        <label>Email</label>
        <input type="email" name="email" required value="<?php echo htmlspecialchars($tamu['email']); ?>">

        <label>Asal / Instansi</label>
        <input type="text" name="asal" required value="<?php echo htmlspecialchars($tamu['asal']); ?>">

        <label>Tujuan</label>
        <select name="tujuan" required>
            <option value="">-- Pilih Tujuan --</option>
            <?php foreach ($daftar_tujuan as $opsi): ?>
                <option value="<?php echo htmlspecialchars($opsi); ?>" <?php echo ($tamu['tujuan'] === $opsi) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($opsi); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Pesan</label>
        <!-- Khusus textarea, isi lama ditaruh di antara tag buka & tutup -->
        <textarea name="pesan" rows="4" required><?php echo htmlspecialchars($tamu['pesan']); ?></textarea>

        <div class="aksi-grup">
            <button type="submit" name="update">Simpan Perubahan</button>
            <a href="index.php?page=home" class="btn-detail">Batal</a>
        </div>
    </form>
<?php else: ?>
    <p>Data tamu tidak ditemukan.</p>
    <p><a href="index.php?page=home">&laquo; Kembali ke Daftar Tamu</a></p>
<?php endif; ?>