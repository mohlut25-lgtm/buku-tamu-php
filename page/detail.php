<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = mysqli_prepare($koneksi, "SELECT * FROM tamu WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tamu = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
?>

<?php if($tamu): ?>
    <h2>Detail Tamu</h2>
    <table>
        <tr>
            <th>ID Tamu</th>
            <td><?php echo $tamu['id']; ?></td>
        </tr>
        <tr>
            <th>Nama Lengkap</th>
            <td><?php echo htmlspecialchars($tamu['nama']); ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?php echo htmlspecialchars($tamu['email']); ?></td>
        </tr>
        <tr>
            <th>Asal/Instansi</th>
            <td><?php echo htmlspecialchars($tamu['asal']); ?></td>
        </tr>
        <tr>
            <th>Tujuan</th>
            <td><?php echo htmlspecialchars($tamu['tujuan']); ?></td>
        </tr>
        <tr>
            <th>Waktu Berkunjung</th>
            <td><?php echo date('Y-m-d H:i:s', strtotime($tamu['tanggal_isi'])); ?></td>
        </tr>
        <tr>
            <th>Pesan</th>
            <td><?php echo nl2br(htmlspecialchars($tamu['pesan'])); ?></td>
        </tr>
        
    </table>

    <div class="aksi-grup" style="margin-top: 15px;">
        <a href="index.php?page=home" class="btn">&laquo; Kembali ke Daftar Tamu</a>
        <a href="index.php?page=edit_tamu&id=<?php echo $tamu['id']; ?>" class="btn-edit">Edit</a>
        <form method="POST" action="index.php?page=home" class="form-inline"
            onsubmit="return confirm('Apakah Anda yakin ingin menghapus tamu ini?');">
            <input type="hidden" name="hapus_id" value="<?php echo $tamu['id']; ?>">
            <button type="submit" name="hapus" class="btn-hapus">Hapus</button>
        </form>
    </div>
    <?php else: ?>
    <p>Tamu tidak ditemukan.</p>
    <p><a href="index.php?page=home">&laquo; Kembali ke Daftar Tamu</a></p>
    <?php endif; ?>