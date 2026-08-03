<?php
session_start();
ob_start();

require_once __DIR__ . '/../config/koneksi.php';


if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

if($_SESSION['role'] != "admin"){
    header("Location: ../index.php");
    exit;
}

$judul = "";
$penulis = "";
$penerbit = "";
$tahun = "";
$stok = "";
$id_kategori = "";
$cover = "";

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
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
        "INSERT INTO buku(judul,penulis,penerbit,tahun,stok,id_kategori,cover)
        VALUES($1,$2,$3,$4,$5,$6,$7)",
        array(
            $judul,
            $penulis,
            $penerbit,
            $tahun,
            $stok,
            $id_kategori,
            $cover
        )
    );

    header('Location: buku.php');
};

$kategori = pg_query($conn, "SELECT * FROM kategori ORDER BY id_kategori ASC")

?>

<div>
    <h1>Tambah</h1>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3 row">
            <label for="judul" class="col-sm-2 col-form-label">Judul</label>
            <div class="col-sm-10">
                <input
                    type="text"
                    class="form-control"
                    id="judul"
                    name="judul"
                    value="<?php echo $judul ?>">
            </div>
        </div>
        <div class="mb-3 row">
            <label for="penulis" class="col-sm-2 col-form-label">Penulis</label>
            <div class="col-sm-10">
                <input
                    type="text"
                    class="form-control"
                    id="penulis"
                    name="penulis"
                    value="<?php echo $penulis ?>">
            </div>
        </div>
        <div class="mb-3 row">
            <label for="penerbit" class="col-sm-2 col-form-label">Penerbit</label>
            <div class="col-sm-10">
                <input
                    type="text"
                    class="form-control"
                    id="penerbit"
                    name="penerbit"
                    value="<?php echo $penerbit ?>">
            </div>
        </div>
        <div class="mb-3 row">
            <label for="tahun" class="col-sm-2 col-form-label">Tahun</label>
            <div class="col-sm-10">
                <input
                    type="number"
                    class="form-control"
                    id="tahun"
                    name="tahun"
                    value="<?php echo $tahun ?>">
            </div>
        </div>
        <div class="mb-3 row">
            <label for="stok" class="col-sm-2 col-form-label">Stok</label>
            <div class="col-sm-10">
                <input
                    type="number"
                    class="form-control"
                    id="stok"
                    name="stok"
                    value="<?php echo $stok ?>">
            </div>
        </div>
        <div class="mb-3 row">
            <label for="id_kategori" class="col-sm-2 col-form-label">Kategori</label>
            <select name="id_kategori" id="id_kategori">
                <option value="">-- Pilih Kategori --</option>
                <?php while ($k = pg_fetch_assoc($kategori)) { ?>
                    <option value="<?= $k['id_kategori'] ?>">
                        <?= $k['id_kategori'] ? $k['nama_kategori'] : '' ?>
                    </option>
                <?php }?>
            </select>
        </div>
        <div class="mb-3 row">
            <label for="cover" class="col-sm-2 col-form-label">Cover</label>
            <div class="col-sm-10">
                <input
                    type="file"
                    class="form-control"
                    id="cover"
                    name="cover"
                >
            </div>
        </div>
        <button name="simpan" class="btn btn-primary">Simpan</button>
    </form>
</div>

<?php
$content = ob_get_clean();
$title = 'Tambah Buku';
require 'layout.php';
