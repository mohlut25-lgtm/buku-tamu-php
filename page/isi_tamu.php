<?php
$pesan_status ="";
$daftar_tujuan = ['Belajar', 'Ngoding', 'Riset', 'Konsultasi', 'Lainnya'];
if(isset($_POST['simpan'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $asal = trim($_POST['asal']);
    $tujuan = isset($_POST['tujuan']) ? trim($_POST['tujuan']) : '';
    $pesan = trim($_POST['pesan']);
    if ($nama === ''|| $email === ''|| $tujuan === ''|| $pesan === '') {
        $pesan_status = "<p class='alert-error'>Nama, Email, Tujuan, Dan Pesan Wajib Diisi!</p>";
    } elseif (!in_array($tujuan, $daftar_tujuan)) {
        $pesan_status = "<p class='alert-error'>Tujuan tidak valid!</p>";  
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO tamu (nama, email, asal, tujuan, pesan) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $nama, $email, $asal, $tujuan, $pesan);
        
        if(mysqli_stmt_execute($stmt)) {
            $pesan_status = "<p class='alert-success'>Terima Kasih, Data Anda Berhasil Disimpan!. 
            <a href='index.php'>Cek Daftar Tamu</a></p>";    
        } else {
            $pesan_status = "<p class='alert-error'>Terjadi kesalahan saat menyimpan data: 
            " . mysqli_error($koneksi) . "</p>";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<h2>Isi Buku Tamu</h2>
<?php echo $pesan_status; ?>
<form method="POST" action="index.php?page=isi_tamu" class="form-tamu">
    <label for="">Nama Lengkap</label>
    <input type="text" name="nama" required placeholder="Contoh: MOH LUTFI">
     <label for="">Email</label>
    <input type="text" name="email" required placeholder="Contoh: admin@gmail.com">
     <label for="">Asal/Instansi</label>
    <input type="text" name="asal" required placeholder="Contoh: SMK Telkom Malang">
     <label for="">Tujuan</label>
    <select name="tujuan" required>
        <option value="">Pilih Tujuan</option>
        <?php foreach ($daftar_tujuan as $tujuan): ?>
            <option value="<?= $tujuan ?>"><?= $tujuan ?></option>
        <?php endforeach; ?>
    </select>
    <label for="">Pesan</label>
    <textarea name="pesan" required placeholder="Tulis pesan Anda di sini..."></textarea>
    <button type="submit" name="simpan">Simpan</button>
</form>