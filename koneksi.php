<?php
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "optik_maroon";

    $conn = mysqli_connect($host, $username, $password, $database);

    if ($conn->connect_error) {
        echo "Gagal menyambungkan ke database" . $conn->connect_error;
        wxit();
    }
?>