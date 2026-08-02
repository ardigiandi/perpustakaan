<?php

include "config/koneksi.php";

$password = password_hash("admin123", PASSWORD_DEFAULT);

pg_query_params(
    $conn,
    "INSERT INTO users
    (nama,username,password,role)
    VALUES($1,$2,$3,$4)",
    array(
        "Administrator",
        "admin",
        $password,
        "admin"
    )
);

echo "Admin berhasil dibuat.";