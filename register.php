<?php
session_start();
include 'config/koneksi.php';


if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $role = "anggota";

    $cek = pg_query_params(
        $conn,
        "SELECT * FROM users WHERE username = $1",
        array($username)
    );

    if (pg_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah terdaftar');</script>";
    } else {
        pg_query_params(
            $conn,
            "INSERT INTO users
            (nama,username,password,role,kelas,alamat,no_hp)
            VALUES($1,$2,$3,$4,$5,$6,$7)",
            array(
                $nama,
                $username,
                $password,
                $role,
                $kelas,
                $alamat,
                $no_hp
            )
        );

        echo "<script>
                alert('Register berhasil');
                location='login.php';
              </script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <title>Document</title>

    <style>
        * {
            font-family: 'Manrope', sans-serif;
        }
        .container{
            margin-top: 50px;
            margin-bottom: 50px;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="card shadow-lg border-0 rounded-4" style="width:600px; ">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-primary mt-3">
                        Perpustakaan
                    </h3>

                    <p class="text-muted">
                        Silakan Register terlebih dahulu
                    </p>
                </div>
                <form method="POST">

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Kelas</label>
                        <input type="text" name="kelas" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" name="register" class="btn btn-primary">
                        Register
                    </button>

                </form>
            </div>
        </div>
    </div>
</body>

</html>