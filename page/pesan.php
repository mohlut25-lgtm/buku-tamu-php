<h2>Pesan & Kesan Tamu</h2>

<?php
$query = mysqli_query($koneksi, "SELECT nama, asal, tujuan, pesan, tanggal_isi FROM tamu ORDER BY id DESC");
?>

<?php if (mysqli_num_rows($query) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($query)): ?>
        <div class="kartu-pesan">
            <strong><?php echo htmlspecialchars($row['nama']); ?></strong>
            <span>(<?php echo htmlspecialchars($row['asal']); ?> &bull; Tujuan: <?php echo htmlspecialchars($row['tujuan']); ?>)</span>
            <p><?php echo nl2br(htmlspecialchars($row['pesan'])); ?></p>
            <small><?php echo date('d M Y H:i', strtotime($row['tanggal_isi'])); ?></small>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>Belum ada pesan dari tamu.</p>
<?php endif; ?>