<?php
    include 'koneksi.php';

    if (empty($_GET['id'])) {
        header("Location: index.php");
        exit();
    }

    $id = (int) $_GET['id'];

    $conn->query("DELETE FROM produk WHERE id = $id");

    header("Location: index.php");
    exit();
?>