<?php

session_start();
ob_start();

require_once "config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id_buku = $_GET['id'];

$q = pg_query_params(
    $conn,
    "SELECT *
    FROM buku
    WHERE id_buku=$1",
    array($id_buku)
);

$buku = pg_fetch_assoc($q);

if (isset($_POST['pinjam'])) {
    $id_user = $_SESSION['id_user'];
    $id_buku = $_POST['id_buku'];
    $tgl_pinjam = $_POST['tanggal_pinjam'];
    $tgl_kembali = $_POST['tanggal_kembali'];

    pg_query_params(
        $conn,
        "INSERT INTO peminjaman
        (id_user,id_buku,tanggal_pinjam,tanggal_kembali,status)
        VALUES($1,$2,$3,$4,$5)",
        array(
            $id_user,
            $id_buku,
            $tgl_pinjam,
            $tgl_kembali,
            "Menunggu"
        )
    );
    echo "<script>
    alert('Pengajuan peminjaman berhasil');
    location='riwayat.php';
    </script>";
}

?>

<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Pinjam Buku</h4>
        </div>

        <div class="card-body">
            <form method="POST">
                <input
                    type="hidden"
                    name="id_buku"
                    value="<?= $buku['id_buku']; ?>">

                <div class="mb-3">
                    <label>Judul Buku</label>
                    <input
                        type="text"
                        class="form-control"
                        value="<?= $buku['judul']; ?>"
                        readonly>
                </div>

                <div class="mb-3">
                    <label>Tanggal Pinjam</label>
                    <input
                        type="date"
                        name="tanggal_pinjam"
                        class="form-control"
                        required>
                </div>

                <div class="mb-3">
                    <label>Tanggal Kembali</label>
                    <input
                        type="date"
                        name="tanggal_kembali"
                        class="form-control"
                        required>
                </div>
                <button
                    class="btn btn-success"
                    name="pinjam">
                    Ajukan Pinjaman
                </button>
                <a
                    href="buku.php"
                    class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = "Pinjam";
require 'layout.php';
