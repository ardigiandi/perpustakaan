<?php

session_start();
require_once __DIR__ . "/../config/koneksi.php";



if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

// if($_SESSION['role'] != "admin"){
//     header("Location: ../index.php");
//     exit;
// }


$judul = "";
$penulis = "";
$penerbit = "";
$tahun = "";
$stok = "";
$id_kategori = "";
$cover = "";

// TAMBAH
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $penulis =  $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];
    $cover = "";

    if ($_FILES['cover']['name'] != "") {
        $cover = time() . "_" . $_FILES['cover']['name'];

        move_uploaded_file(
            $_FILES['cover']['tmp_name'],
            "../upload/" . $cover
        );
    }

    pg_query_params(
        $conn,
        "INSERT INTO buku(judul,penulis,penerbit,tahun,stok,cover,id_kategori) 
        VALUES($1,$2,$3,$4,$5,$6,$7)",
        array(
            $judul,
            $penulis,
            $penerbit,
            $tahun,
            $stok,
            $cover,
            $id_kategori
        )
    );

    header("Location: buku.php");
    exit;
}

// HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    $ambil = pg_query_params($conn, "SELECT * FROM buku WHERE id_buku=$1", array($id));

    $row = pg_fetch_assoc($ambil);

    if ($row && $row['cover'] != "") {
        @unlink("../upload/" . $row['cover']);
    }

    pg_query_params(
        $conn,
        "DELETE FROM buku WHERE id_buku=$1",
        array($id)
    );

    header("Location: buku.php");
    exit;
}

if (isset($_POST['update'])) {

    $id = $_POST['id'];

    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];

    $coverLama = $_POST['cover_lama'];

    if ($_FILES['cover']['name'] != "") {

        if ($coverLama != "") {
            @unlink("../upload/" . $coverLama);
        }

        $cover = time() . "_" . $_FILES['cover']['name'];

        move_uploaded_file(
            $_FILES['cover']['tmp_name'],
            "../upload/" . $cover
        );
    } else {

        $cover = $coverLama;
    }

    pg_query_params(
        $conn,
        "UPDATE buku
        SET
        judul=$1,
        penulis=$2,
        penerbit=$3,
        tahun=$4,
        stok=$5,
        cover=$6,
        id_kategori=$7
        WHERE id_buku=$8",
        array(
            $judul,
            $penulis,
            $penerbit,
            $tahun,
            $stok,
            $cover,
            $id_kategori,
            $id
        )
    );

    header("Location: buku.php");
    exit;
}


// EDIT
$edit = false;
$e = [];

if (isset($_GET['edit'])) {
    $edit = true;

    $q = pg_query_params($conn, "SELECT * FROM buku WHERE id_buku=$1", array($_GET['edit']));

    $e = pg_fetch_assoc($q);
}

//UPDATE
if (isset($_GET['update'])) {

    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];

    $coverLama = $_POST['cover_lama'];

    if ($_FILES['cover']['cover_lama'] != "") {
        if ($coverLama != "") {
            @unlink("../upload/" . $coverLama);
        }

        $cover = time() . "_" . $_FILES['cover']['name'];

        move_uploaded_file(
            $_FILES['cover']['tmp_name'],
            "../upload/" . $cover
        );
    } else {
        $cover = $coverLama;
    }

    pg_query_params(
        $conn,
        "UPDATE buku 
        SET
        judul=$1,
        penulis=$2,
        penerbit=$3,
        tahun=$4,
        stok=$5,
        cover=$6,
        id_kategori=$7
        WHERE id_buku=$8",
        array(
            $judul,
            $penulis,
            $penerbit,
            $tahun,
            $stok,
            $cover,
            $id_kategori,
            $id
        )
    );

    header("Location: buku.php");
    exit;
}


$kategori = pg_query($conn, "SELECT * FROM kategori ORDER BY id_kategori ASC");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
    <title>Data Buku</title>

    <style>
        * {
            font-family: "Manrope", sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .container{
            margin-top: 80px;
            margin-bottom: 80px;
        }

        .container-form {
            max-width: 1000px;
            margin: 0 auto;
            padding-left: 20px;
            padding-right: 20px;
            margin-top: 50px;
            display: flex;
            justify-content: center;
        }

        .card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
        }

        .card-header {
            padding: 15px 20px;
            font-weight: bold;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #0d6efd;
            color: white;
            text-align: center;
            vertical-align: middle;
        }

        .table td {
            vertical-align: middle;
        }

        .table img {
            width: 70px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
        }

        .btn {
            border-radius: 8px;
            margin: 2px;
        }

        .btn-warning {
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            transition: .2s;
        }
    </style>
</head>

<?php require_once __DIR__ . "/../components/navbar.php"; ?>

<body>
  <div class="container">
      <div class="container-form">
        <form action="" method="POST" enctype="multipart/form-data">
            <?php if ($edit) { ?>

                <input type="hidden" name="id" value="<?= $e['id_buku']; ?>">
                <input type="hidden" name="cover_lama" value="<?= $e['cover']; ?>">

            <?php } ?>


            <div class="mb-3 row">
                <label for="judul" class="col-sm-2 col-form-label">Judul</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="judul" id="judul" value="<?= $edit ? $e['judul'] : '' ?>" required>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="penulis" class="col-sm-2 col-form-label">Penulis</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="penulis" id="penulis"
                        value="<?= $edit ? $e['penulis'] : '' ?>" required>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="penerbit" class="col-sm-2 col-form-label">Penerbit</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="penerbit" id="penerbit"
                        value="<?= $edit ? $e['penerbit'] : '' ?>" required>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="tahun" class="col-sm-2 col-form-label">Tahun</label>
                <div class="col-sm-10">
                    <input type="number" class="form-control" name="tahun" id="tahun"
                        value="<?= $edit ? $e['tahun'] : '' ?>" required>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="stok" class="col-sm-2 col-form-label">Stok</label>
                <div class="col-sm-10">
                    <input type="number" class="form-control" name="stok" id="stok"
                        value="<?= $edit ? $e['stok'] : '' ?>" required>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="id_kategori" class="col-sm-2 col-form-label">Kategori</label>

                <div class="col-sm-10">
                    <select name="id_kategori" id="id_kategori" class="form-select" required>

                        <option value="">-- Pilih Kategori --</option>

                        <?php while ($k = pg_fetch_assoc($kategori)) { ?>

                            <option value="<?= $k['id_kategori']; ?>">
                                <?= ($edit && $e['id_kategori'] == $k['id_kategori']) ? 'selected' : '' ?>
                                <?= $k['nama_kategori']; ?>
                            </option>

                        <?php } ?>

                    </select>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="cover" class="col-sm-2 col-form-label">Cover</label>
                <div class="col-sm-10">
                    <input type="file" name="cover" class="form-control">
                </div>
            </div>
            <div class="col-md-12">
                <?php
                if ($edit && $e['cover'] != '') {
                    echo "<img src='../upload/$e[cover]' width='120' class='img-thumbnail mb-3'>";
                }
                ?>
            </div>
            <div>
                <?php if ($edit) { ?>
                    <button class="btn btn-warning" name="update">Update</button>
                    <a href="buku.php" class="btn btn-secondary">Batal</a>
                <?php } else { ?>
                    <button class="btn btn-primary" name="simpan">Simpan</button>
                <?php } ?>
            </div>
        </form>
    </div>


    <?php
        $data = pg_query($conn, "
        SELECT
            b.id_buku,
            b.judul,
            b.penulis,
            b.penerbit,
            b.tahun,
            b.stok,
            b.cover,
            k.nama_kategori
        FROM buku b
        JOIN kategori k
        ON b.id_kategori = k.id_kategori
        ORDER BY b.id_buku DESC
        ");

        ?>

    <!-- Menampilkan Data -->
    <div class="container-fluid px-5 mt-4">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Data Buku</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th scope="row">No</th>
                            <th scope="row">Cover</th>
                            <th scope="row">Judul</th>
                            <th scope="row">Penulis</th>
                            <th scope="row">Penerbit</th>
                            <th scope="row">Tahun</th>
                            <th scope="row">Ketegori</th>
                            <th scope="row">Stok</th>
                            <th scope="row">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($d = pg_fetch_assoc($data)) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <?php
                                    if ($d['cover'] != "") {
                                    ?>
                                        <img
                                            src="../upload/<?= $d['cover']; ?>"
                                            width="70"
                                            height="90"
                                            class="img-thumbnail">
                                    <?php
                                    } else {
                                    ?>
                                        <span class="text-muted">Tidak Ada</span>
                                    <?php } ?>
                                </td>

                                <td><?= htmlspecialchars($d['judul']); ?></td>
                                <td><?= htmlspecialchars($d['penulis']); ?></td>
                                <td><?= htmlspecialchars($d['penerbit']); ?></td>
                                <td><?= $d['tahun']; ?></td>
                                <td><?= htmlspecialchars($d['nama_kategori']); ?></td>
                                <td><?= $d['stok']; ?></td>
                                <td>
                                    <a
                                        href="?edit=<?= $d['id_buku']; ?>"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                    <a
                                        href="?hapus=<?= $d['id_buku']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

  </div>
  <link rel="stylesheet" href="/bootstrap/js/bootstrap.min.js">
</body>

</html>