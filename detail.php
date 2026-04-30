<?php require_once 'layout/web_header.php'; ?>
<?php include 'koneksi.php'; ?>

<?php
    if (empty($_GET['id'])) {
        header("Location: produk.php");
        exit();
    }

    $id   = (int) $_GET['id'];
    $data = $conn->query("SELECT * FROM produk WHERE id = $id")->fetch_assoc();

    if (!$data) {
        header("Location: produk.php");
        exit();
    }
?>

<div class="container">

    <!-- tombol kembali -->
    <a href="produk.php" class="btn btn-outline-primary rounded-pill mb-4 fw-semibold">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog
    </a>

    <div class="row g-4">

        <!-- gambar -->
        <div class="col-md-5">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="d-flex align-items-center justify-content-center"
                style="height:300px;background:#e8f0fe;">
                <?php if (!empty($data['gambar'])): ?>
                    <img src="<?= htmlspecialchars($data['gambar']) ?>"
                        alt="<?= htmlspecialchars($data['nama_produk']) ?>"
                        style="width:100%;height:300px;object-fit:cover;">
                <?php else: ?>
                    <i class="bi bi-eyeglasses text-primary" style="font-size:6rem;"></i>
                <?php endif; ?>
            </div>
            </div>
        </div>

        <!-- info produk -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">

                    <span class="badge rounded-pill mb-2" style="background:#e8f0fe;color:#1a56db;">
                        <?= htmlspecialchars($data['merk']) ?>
                    </span>

                    <h3 class="fw-bold mb-1"><?= htmlspecialchars($data['nama_produk']) ?></h3>

                    <p class="text-muted small mb-3">
                        <i class="bi bi-layers me-1"></i><?= htmlspecialchars($data['tipe_lensa']) ?>
                    </p>

                    <h4 class="fw-bold mb-3" style="color:#1341b0;">
                        Rp <?= number_format($data['harga'], 0, ',', '.') ?>
                    </h4>

                    <!-- stok -->
                    <div class="mb-3">
                        <?php if ($data['stok'] <= 0): ?>
                            <span class="badge bg-danger">Stok Habis</span>
                        <?php elseif ($data['stok'] <= 5): ?>
                            <span class="badge bg-warning text-dark">
                                Stok Terbatas — <?= $data['stok'] ?> unit
                            </span>
                        <?php else: ?>
                            <span class="badge bg-success">
                                Tersedia — <?= $data['stok'] ?> unit
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- deskripsi -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-1">Deskripsi Produk</h6>
                        <p class="text-muted small mb-0">
                            <?= htmlspecialchars($data['deskripsi'] ?? 'Tidak ada deskripsi.') ?>
                        </p>
                    </div>

                    <!-- info tambahan -->
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="bg-light rounded-3 p-3 text-center">
                                <i class="bi bi-tag text-primary d-block mb-1"></i>
                                <small class="text-muted">Merk</small>
                                <div class="fw-semibold small"><?= htmlspecialchars($data['merk']) ?></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light rounded-3 p-3 text-center">
                                <i class="bi bi-layers text-primary d-block mb-1"></i>
                                <small class="text-muted">Tipe Lensa</small>
                                <div class="fw-semibold small"><?= htmlspecialchars($data['tipe_lensa']) ?></div>
                            </div>
                        </div>
                    </div>

                    <a href="produk.php" class="btn btn-primary w-100 rounded-pill fw-bold py-2">
                        <i class="bi bi-bag me-2"></i>Beli Sekarang
                    </a>

                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once 'layout/web_footer.php'; ?>