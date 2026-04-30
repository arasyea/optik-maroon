<?php require_once 'layout/web_header.php' ; ?>
<?php include 'koneksi.php' ; ?>

<div class = "container">

    <!-- judul halaman -->
     <div class="d-flex align-items-end justify-content-between mb-4">
        <div>
            <h2 class = "fw-bold mb-1" style = "color:#1341b0;">
                <i class = "bi bi-eyeglasses me-2"></i>Daftar Produk
             </h2>
            <p class="text-muted mb-0 small">Kelola semua produk kacamata & lensa Maroon Optik</p>
        </div>
    </div>

    <!-- tabel produk -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr style="background:#1a56db;color:#fff;">
                        <th class="ps-4 py-3">No</th>
                        <th>Nama Produk</th>
                        <th>Merk</th>
                        <th>Tipe Lensa</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Deskripsi</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $result = $conn->query("SELECT * FROM produk ORDER BY id DESC");
                        if ($result->num_rows > 0):
                            $no = 1;    
                              while ($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                         <td class="ps-4 text-muted small"><?= $no++ ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['nama_produk']) ?></td>
                        <td><?= htmlspecialchars($row['merk']) ?></td>
                        <td class="small text-muted"><?= htmlspecialchars($row['tipe_lensa']) ?></td>
                        <td class="fw-semibold" style="color:#1341b0;">
                            Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                        </td>
                        <td><?= $row['stok'] ?> unit</td>
                        <td class="small text-muted">
                            <?= htmlspecialchars(mb_strimwidth($row['deskripsi'] ?? '-', 0, 60, '...')) ?>
                        </td>
                        <td class="text-center pe-4">
                            <a href="edit.php?id=<?= $row['id'] ?>"
                               class="btn btn-sm btn-warning rounded-pill px-3 me-1 fw-semibold">
                                <i class="bi bi-pencil-square me-1"></i>Edit
                            </a>
                            <a href="delete.php?id=<?= $row['id'] ?>"
                               class="btn btn-sm btn-danger rounded-pill px-3 fw-semibold"
                               onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                <i class="bi bi-trash me-1"></i>Hapus
                            </a>
                        </td>
                    </tr>
                    <?php
                            endwhile;
                        else:
                    ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                            Belum ada produk.
                            <a href="tambah.php" class="text-primary fw-semibold">Tambah sekarang!</a>
                        </td>
                    </tr>
                     <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once 'layout/web_footer.php'; ?>