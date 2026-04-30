<?php
    $host = "localhost";
    $username = "root";
    $password = "";

     $conn = mysqli_connect($host, $username, $password);

    if ($conn->connect_error) {
        die("Gagal konek: " . $conn->connect_error);
    }

    $conn->query("CREATE DATABASE IF NOT EXISTS optik_maroon");
    $conn->select_db("optik_maroon");

    $sql = "CREATE TABLE IF NOT EXISTS produk (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        nama_produk VARCHAR(100)    NOT NULL,
        merk        VARCHAR(50)     NOT NULL,
        tipe_lensa  VARCHAR(50)     NOT NULL,
        harga       DECIMAL(12,2)   NOT NULL,
        stok        INT             NOT NULL DEFAULT 0,
        deskripsi   TEXT
    )";

    if ($conn->query($sql)) {
        echo "Database & tabel berhasil dibuat!";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
?> 