<?php require_once 'layout/web_header.php'; ?>
<?php include 'koneksi.php'; ?>
    
<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama_produk = $_POST['nama_produk'];
        $merk       = $_POST['merk'];
        $tipe_lensa  = $_POST['tipe_lensa'];
        $harga       = $_POST['harga'];
        $stok        = $_POST['stok'];
        $deskripsi   = $_POST['deskripsi'];

        $gambar = $_POST['gambar'];

        $stmt = $conn->prepare("INSERT INTO produk (nama_produk, merk, tipe_lensa, harga, stok, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdiss", $nama_produk, $merk, $tipe_lensa, $harga, $stok, $deskripsi, $gambar);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Gagal menyimpan: " . $conn->error;
        }
    }
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-lg border-0 rounded-4 bg-body-tertiary">
                <div class="card-body p-5">

                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex justify-content-center align-items-center mb-3"
                             style="width:60px;height:60px;">
                            <i class="bi bi-plus-circle-fill fs-3"></i>
                        </div>
                        <h3 class="fw-bold mb-0">Tambah Produk</h3>
                        <p class="text-secondary small">Masukkan data produk baru ke sistem</p>
                    </div>

                    <?php if (!empty($error)): ?>
                    <div class="alert alert-danger rounded-3 border-0 small mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?>
                    </div>
                    <?php endif; ?>

                    <form action="tambah.php" method="POST">

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control rounded-3" id="nama_produk" name="nama_produk"
                                   placeholder="Nama Produk" required>
                            <label for="nama_produk"><i class="bi bi-eyeglasses me-2"></i>Nama Produk</label>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="merk" name="merk" required>
                                        <option value="" disabled selected>Pilih...</option>
                                        <option value="Ray-Ban">Ray-Ban</option>
                                        <option value="Oakley">Oakley</option>
                                        <option value="Silhouette">Silhouette</option>
                                        <option value="Rodenstock">Rodenstock</option>
                                        <option value="Essilor">Essilor</option>
                                        <option value="Zeiss">Zeiss</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                    <label for="merk"><i class="bi bi-tag me-2"></i>Merk</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="tipe_lensa" name="tipe_lensa" required>
                                        <option value="" disabled selected>Pilih...</option>
                                        <option value="Single Vision">Single Vision</option>
                                        <option value="Bifocal">Bifocal</option>
                                        <option value="Progressive">Progressive</option>
                                        <option value="Photochromic">Photochromic</option>
                                        <option value="Anti Radiasi">Anti Radiasi</option>
                                        <option value="Sunglasses">Sunglasses</option>
                                    </select>
                                    <label for="tipe_lensa"><i class="bi bi-layers me-2"></i>Tipe Lensa</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" class="form-control rounded-3" id="harga" name="harga"
                                           placeholder="Harga" min="0" step="1000" required>
                                    <label for="harga"><i class="bi bi-currency-dollar me-2"></i>Harga (Rp)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" class="form-control rounded-3" id="stok" name="stok"
                                           placeholder="Stok" min="0" required>
                                    <label for="stok"><i class="bi bi-box-seam me-2"></i>Stok</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-floating mb-4">
                            <textarea class="form-control rounded-3" id="deskripsi" name="deskripsi"
                                    placeholder="Deskripsi" style="height:100px;"></textarea>
                            <label for="deskripsi"><i class="bi bi-card-text me-2"></i>Deskripsi</label>
                        </div>
                        <div class="form-floating mb-4">
                            <textarea class="form-control rounded-3" id="deskripsi" name="deskripsi"
                                      placeholder="Deskripsi" style="height:100px;"></textarea>
                            <label for="deskripsi"><i class="bi bi-card-text me-2"></i>Deskripsi</label>
                        </div>

                        <button class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm mb-3" type="submit">
                            <i class="bi bi-save me-2"></i>Simpan Produk
                        </button>
                        <a href="index.php" class="btn btn-outline-secondary w-100 py-2 rounded-pill">
                            Batal & Kembali
                        </a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'layout/web_footer.php'; ?>