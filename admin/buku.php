<?php

session_start();
ob_start();
require_once __DIR__ . "/../config/koneksi.php";


if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != "admin") {
    header("Location: ../index.php");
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
        <div class=" bg-dark p-2 text-white">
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
                                    class="btn btn-warning btn-sm"
                                    type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#edit<?= $d['id_buku'] ?>">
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

                        <!-- Modal -->
                        <div class="modal fade" id="edit<?= $d['id_buku'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">

                                    <form action="" method="POST" enctype="multipart/form-data">

                                        <div class="modal-header">
                                            <h5 class="modal-title">
                                                Edit Buku
                                            </h5>

                                            <button
                                                type="button"
                                                class="btn-close"
                                                data-bs-dismiss="modal">
                                            </button>
                                        </div>

                                        <div class="modal-body">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= $d['id_buku'] ?>">

                                            <input
                                                type="hidden"
                                                name="cover_lama"
                                                value="<?= $d['cover'] ?>">

                                            <div class="mb-3">
                                                <label>Judul</label>
                                                <input
                                                    type="text"
                                                    name="judul"
                                                    class="form-control"
                                                    value="<?= htmlspecialchars($d['judul']) ?>">
                                            </div>

                                            <div class="mb-3">
                                                <label>Penulis</label>
                                                <input
                                                    type="text"
                                                    name="penulis"
                                                    class="form-control"
                                                    value="<?= htmlspecialchars($d['penulis']) ?>">
                                            </div>

                                            <div class="mb-3">
                                                <label>Penerbit</label>
                                                <input
                                                    type="text"
                                                    name="penerbit"
                                                    class="form-control"
                                                    value="<?= htmlspecialchars($d['penerbit']) ?>">
                                            </div>

                                            <div class="mb-3">
                                                <label>Tahun</label>
                                                <input
                                                    type="number"
                                                    name="tahun"
                                                    class="form-control"
                                                    value="<?= $d['tahun'] ?>">
                                            </div>

                                            <div class="mb-3">
                                                <label>Stok</label>
                                                <input
                                                    type="number"
                                                    name="stok"
                                                    class="form-control"
                                                    value="<?= $d['stok'] ?>">
                                            </div>

                                            <div class="mb-3">
                                                <label>Kategori</label>

                                                <select
                                                    name="id_kategori"
                                                    class="form-select">

                                                    <?php
                                                    $kat = pg_query($conn, "SELECT * FROM kategori");

                                                    while ($k = pg_fetch_assoc($kat)) {
                                                    ?>

                                                        <option
                                                            value="<?= $k['id_kategori'] ?>"
                                                            <?= $k['nama_kategori'] == $d['nama_kategori'] ? 'selected' : '' ?>>
                                                            <?= $k['nama_kategori'] ?>
                                                        </option>

                                                    <?php } ?>

                                                </select>
                                            </div>

                                            <div class="mb-3">

                                                <label>Cover Sekarang</label><br>

                                                <?php if ($d['cover'] != "") { ?>

                                                    <img
                                                        src="../upload/<?= $d['cover'] ?>"
                                                        width="100"
                                                        class="mb-2">

                                                <?php } ?>

                                                <input
                                                    type="file"
                                                    name="cover"
                                                    class="form-control">

                                            </div>

                                        </div>

                                        <div class="modal-footer">

                                            <button
                                                type="button"
                                                class="btn btn-secondary"
                                                data-bs-dismiss="modal">
                                                Batal
                                            </button>

                                            <button
                                                type="submit"
                                                name="update"
                                                class="btn btn-primary">
                                                Simpan
                                            </button>

                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>



</div>

<?php
$content = ob_get_clean();
$title = 'admin buku';
require 'layout.php';
