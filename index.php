<?php require_once 'layout/web_header.php'; ?>
<?php include 'koneksi.php'; ?>

<!-- hero section -->
<div style="background:linear-gradient(135deg,#1341b0,#1a56db);color:#fff;padding:80px 0;">
    <div class="container text-center">
        <div class="mb-3">
            <i class="bi bi-eyeglasses" style="font-size:4rem;color:#38bdf8;"></i>
        </div>
        <h1 class="fw-bold mb-3" style="font-size:2.8rem;">
            Temukan Kacamata <span style="color:#38bdf8;">Terbaik</span> Kamu
        </h1>
        <p class="mb-4" style="color:rgba(255,255,255,.8);font-size:1.1rem;max-width:500px;margin:0 auto;">
            Koleksi kacamata premium & lensa berkualitas dari merk ternama dunia
        </p>
        <a href="produk.php" class="btn btn-light fw-bold rounded-pill px-5 py-3 shadow"
           style="color:#1a56db;font-size:1rem;">
            <i class="bi bi-grid me-2"></i>Lihat Koleksi
        </a>
    </div>
</div>

<!-- produk terbaru -->
<div class="container mt-5">
    <h4 class="fw-bold mb-1" style="color:#1341b0;">Produk Terbaru</h4>
    <p class="text-muted small mb-4">Koleksi terbaru yang baru masuk</p>

    <div class="row g-4">
        <?php
            $result = $conn->query("SELECT * FROM produk ORDER BY id DESC LIMIT 4");
            while ($row = $result->fetch_assoc()):
        ?>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="rounded-3 mb-3 overflow-hidden d-flex align-items-center justify-content-center"
                        style="height:80px;background:#e8f0fe;">
                        <?php if (!empty($row['gambar'])): ?>
                            <img src="<?= htmlspecialchars($row['gambar']) ?>"
                                alt="<?= htmlspecialchars($row['nama_produk']) ?>"
                                style="width:100%;height:80px;object-fit:cover;">
                        <?php else: ?>
                            <i class="bi bi-eyeglasses text-primary" style="font-size:2.5rem;"></i>
                        <?php endif; ?>
                    </div>
                    <span class="badge rounded-pill mb-2" style="background:#e8f0fe;color:#1a56db;">
                        <?= htmlspecialchars($row['merk']) ?>
                    </span>
                    <h6 class="fw-bold mb-1"><?= htmlspecialchars($row['nama_produk']) ?></h6>
                    <p class="small text-muted mb-2"><?= htmlspecialchars($row['tipe_lensa']) ?></p>
                    <div class="fw-bold mb-3" style="color:#1341b0;">
                        Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                    </div>
                    <a href="detail.php?id=<?= $row['id'] ?>"
                       class="btn btn-primary w-100 rounded-pill btn-sm fw-semibold">
                        <i class="bi bi-eye me-1"></i>Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <div class="text-center mt-4">
        <a href="produk.php" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
            Lihat Semua Produk <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</div>

<!-- keunggulan -->
<div class="container my-5">
    <h4 class="fw-bold mb-1 text-center" style="color:#1341b0;">Kenapa Maroon Optik?</h4>
    <p class="text-muted small mb-4 text-center">Kami hadir untuk kebutuhan penglihatanmu</p>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100">
                <i class="bi bi-award text-primary mb-3" style="font-size:2.5rem;"></i>
                <h6 class="fw-bold">Produk Original</h6>
                <p class="small text-muted mb-0">Semua produk 100% original bergaransi resmi dari distributor</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100">
                <i class="bi bi-truck text-primary mb-3" style="font-size:2.5rem;"></i>
                <h6 class="fw-bold">Pengiriman Cepat</h6>
                <p class="small text-muted mb-0">Pengiriman ke seluruh Indonesia dengan aman dan terpercaya</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100">
                <i class="bi bi-headset text-primary mb-3" style="font-size:2.5rem;"></i>
                <h6 class="fw-bold">Konsultasi Gratis</h6>
                <p class="small text-muted mb-0">Tim optik profesional siap membantu memilih kacamata terbaik</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'layout/web_footer.php'; ?>