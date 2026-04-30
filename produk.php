<?php require_once 'layout/web_header.php'; ?>
<?php include 'koneksi.php'; ?>

<div class="container">

    <!-- judul -->
    <div class="text-center mb-5">
        <h2 class="fw-bold mb-1" style="color:#1341b0;">
            <i class="bi bi-grid me-2"></i>Katalog Produk
        </h2>
        <p class="text-muted small">Temukan kacamata & lensa yang sesuai kebutuhanmu</p>
    </div>

    <!-- card produk -->
    <div class="row g-4">
        <?php
            $result = $conn->query("SELECT * FROM produk ORDER BY id DESC");
            if ($result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">

                    <!-- gambar placeholder -->
                    <div class="rounded-3 mb-3 overflow-hidden d-flex align-items-center justify-content-center"
                    style="height:120px;background:#e8f0fe;">
                    <?php if (!empty($row['gambar'])): ?>
                        <img src="<?= htmlspecialchars($row['gambar']) ?>"
                            alt="<?= htmlspecialchars($row['nama_produk']) ?>"
                            style="width:100%;height:120px;object-fit:cover;">
                    <?php else: ?>
                        <i class="bi bi-eyeglasses text-primary" style="font-size:3rem;"></i>
                    <?php endif; ?>
                </div>

                    <!-- badge merk -->
                    <span class="badge rounded-pill mb-2" style="background:#e8f0fe;color:#1a56db;">
                        <?= htmlspecialchars($row['merk']) ?>
                    </span>

                    <!-- nama & tipe -->
                    <h6 class="fw-bold mb-1"><?= htmlspecialchars($row['nama_produk']) ?></h6>
                    <p class="small text-muted mb-1">
                        <i class="bi bi-layers me-1"></i><?= htmlspecialchars($row['tipe_lensa']) ?>
                    </p>

                    <!-- stok -->
                    <p class="small mb-2">
                        <?php if ($row['stok'] <= 0): ?>
                            <span class="badge bg-danger">Stok Habis</span>
                        <?php elseif ($row['stok'] <= 5): ?>
                            <span class="badge bg-warning text-dark">Stok Terbatas</span>
                        <?php else: ?>
                            <span class="badge bg-success">Tersedia</span>
                        <?php endif; ?>
                    </p>

                    <!-- harga -->
                    <div class="fw-bold mb-3" style="color:#1341b0;font-size:1.1rem;">
                        Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                    </div>

                    <a href="detail.php?id=<?= $row['id'] ?>"
                       class="btn btn-primary w-100 rounded-pill btn-sm fw-semibold">
                        <i class="bi bi-eye me-1"></i>Lihat Detail
                    </a>

                </div>
            </div>
        </div>
        <?php
                endwhile;
            else:
        ?>
        <div class="col-12 text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
            Belum ada produk tersedia.
        </div>
        <?php endif; ?>
    </div>

</div>

<?php require_once 'layout/web_footer.php'; ?>