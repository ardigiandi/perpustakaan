<?php
session_start();


include 'config/koneksi.php';

if(isset($_SESSION['login'])){
    if($_SESSION['role'] == "admin"){
        header('Location: admin/buku.php');
    } else{
         header("Location: index.php");
    }
    exit;
}

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = pg_query_params(
        $conn,
        "SELECT * FROM users WHERE username=$1",
        array($username)
    );

    if(pg_num_rows($query)>0){

        $user = pg_fetch_assoc($query);

        if(password_verify($password,$user['password'])){

            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if($user['role']=="admin"){
                header("Location: admin/buku.php");
            }else{
                header("Location: index.php");
            }

            exit;

        }else{

            echo "<script>alert('Password salah');</script>";

        }

    }else{

        echo "<script>alert('Username tidak ditemukan');</script>";

    }

}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
    <title>Login admin</title>

    <style>
        *{
            font-family: "Manrope", sans-serif;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="card shadow-lg border-0 rounded-4" style="width:420px;">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-primary mt-3">
                        Perpustakaan
                    </h3>

                    <p class="text-muted">
                        Silakan login terlebih dahulu
                    </p>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Username
                        </label>

                        <input
                            type="text"
                            name="username"
                            class="form-control form-control-lg"
                            placeholder="Masukkan Username">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control form-control-lg"
                            placeholder="Masukkan Password">
                    </div>

                    <button
                        name="login"
                        class="btn btn-primary btn-lg w-100">
                        Login
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>