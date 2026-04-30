<?php require_once 'layout/web_header.php'; ?>
<?php include 'koneksi.php'; ?>

<?php
    if (empty($_GET['id'])) {
        header("Location: index.php");
        exit();
    }

    $id   = (int) $_GET['id'];
    $data = $conn->query("SELECT * FROM produk WHERE id = $id")->fetch_assoc();

    if (!$data) {
        header("Location: index.php");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama_produk = $_POST['nama_produk'];
        $merk       = $_POST['merk'];
        $tipe_lensa  = $_POST['tipe_lensa'];
        $harga       = $_POST['harga'];
        $stok        = $_POST['stok'];
        $deskripsi   = $_POST['deskripsi'];
        $gambar      = $_POST['gambar'];

        $stmt = $conn->prepare("UPDATE produk SET nama_produk=?, merk=?, tipe_lensa=?, harga=?, stok=?, deskripsi=?, gambar=? WHERE id=?");
        $stmt->bind_param("sssdissi", $nama_produk, $merk, $tipe_lensa, $harga, $stok, $deskripsi, $gambar, $id);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Gagal memperbarui: " . $conn->error;
        }
    }
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-lg border-0 rounded-4 bg-body-tertiary">
                <div class="card-body p-5">

                    <div class="text-center mb-4">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex justify-content-center align-items-center mb-3"
                             style="width:60px;height:60px;">
                            <i class="bi bi-pencil-square fs-3"></i>
                        </div>
                        <h3 class="fw-bold mb-0">Edit Produk</h3>
                        <p class="text-secondary small">Perbarui informasi produk</p>
                    </div>

                    <?php if (!empty($error)): ?>
                    <div class="alert alert-danger rounded-3 border-0 small mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?>
                    </div>
                    <?php endif; ?>

                    <form action="edit.php?id=<?= $id ?>" method="POST">

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control rounded-3" id="nama_produk" name="nama_produk"
                                   placeholder="Nama Produk"
                                   value="<?= htmlspecialchars($data['nama_produk']) ?>" required>
                            <label for="nama_produk"><i class="bi bi-eyeglasses me-2"></i>Nama Produk</label>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="merk" name="merk" required>
                                        <?php
                                            $merks = ['Ray-Ban','Oakley','Silhouette','Rodenstock','Essilor','Zeiss','Lainnya'];
                                            foreach ($merks as $m):
                                        ?>
                                        <option value="<?= $m ?>" <?= $data['merk'] === $m ? 'selected' : '' ?>>
                                            <?= $m ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="merk"><i class="bi bi-tag me-2"></i>Merk</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="tipe_lensa" name="tipe_lensa" required>
                                        <?php
                                            $tipes = ['Single Vision','Bifocal','Progressive','Photochromic','Anti Radiasi','Sunglasses'];
                                            foreach ($tipes as $t):
                                        ?>
                                        <option value="<?= $t ?>" <?= $data['tipe_lensa'] === $t ? 'selected' : '' ?>>
                                            <?= $t ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="tipe_lensa"><i class="bi bi-layers me-2"></i>Tipe Lensa</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" class="form-control rounded-3" id="harga" name="harga"
                                           placeholder="Harga" min="0" step="1000"
                                           value="<?= $data['harga'] ?>" required>
                                    <label for="harga"><i class="bi bi-currency-dollar me-2"></i>Harga (Rp)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" class="form-control rounded-3" id="stok" name="stok"
                                           placeholder="Stok" min="0"
                                           value="<?= $data['stok'] ?>" required>
                                    <label for="stok"><i class="bi bi-box-seam me-2"></i>Stok</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="url" class="form-control rounded-3" id="gambar" name="gambar"
                                placeholder="URL Gambar"
                                value="<?= htmlspecialchars($data['gambar'] ?? '') ?>">
                            <label for="gambar"><i class="bi bi-image me-2"></i>URL Gambar</label>
                        </div>
                        <div class="form-floating mb-4">
                            <textarea class="form-control rounded-3" id="deskripsi" name="deskripsi"
                                      placeholder="Deskripsi" style="height:100px;"><?= htmlspecialchars($data['deskripsi'] ?? '') ?></textarea>
                            <label for="deskripsi"><i class="bi bi-card-text me-2"></i>Deskripsi</label>
                        </div>

                        <button class="btn btn-warning w-100 py-3 rounded-pill fw-bold shadow-sm mb-3 text-dark" type="submit">
                            <i class="bi bi-check2-circle me-2"></i>Simpan Perubahan
                        </button>
                        <a href="index.php" class=