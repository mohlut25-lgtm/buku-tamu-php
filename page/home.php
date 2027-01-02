<?php
$pesan_hapus = "";
if (isset($_POST['hapus'])) {
    $hapus_id = isset($_POST['hapus_id']) ? (int) $_POST['hapus_id'] : 0;

    if ($hapus_id > 0) {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM tamu WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $hapus_id);
        if (mysqli_stmt_execute($stmt)) {
            $pesan_hapus = " <p class='alert-success'>Data tamu berhasil dihapus.</p>";
        } else {
            $pesan_hapus = " <p class='alert-error'>Terjadi kesalahan saat menghapus data tamu.</p>";
        }
mysqli_stmt_close($stmt);
    }
}
?>
<div class="atas-halaman">
<h2>Daftar Tamu</h2>
<p><a href="index.php?page=isi_tamu" class="btn">+ Isi Buku Tamu</a></p></div>
<?php echo $pesan_hapus; ?>
<?php
$query = mysqli_query($koneksi, "SELECT * FROM tamu ORDER BY id DESC");
?>
<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>NO</th>
            <th>Nama</th>
            <th>Asal/Instansi</th>
            <th>Tujuan</th>
            <th>Pesan</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($query) > 0): ?>
            <?php $no = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                <td><?php echo htmlspecialchars($row['asal']); ?></td>
                <td><span class="badge"><?php echo htmlspecialchars($row['tujuan']); ?></span></td>
                <td><?php echo htmlspecialchars($row['pesan']); ?></td>
                <td><?php echo date('d M Y H:i', strtotime($row['tanggal_isi'])); ?></td>
                <td>
                    <div class="aksi-grup">
                        <a href="index.php?page=detail&id=<?php echo $row['id']; ?>" class="btn-detail">Detail</a>
                        <a href="index.php?page=edit_tamu&id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                        <form method="POST" action="index.php?page=home" class="form-inline"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus tamu ini?');">
                            <input type="hidden" name="hapus_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" name="hapus" class="btn-hapus">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">Belum ada tamu yang mengisi.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</div>