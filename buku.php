<?php
session_start();
ob_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login']) ||  $_SESSION['role'] != 'anggota') {
    header("Location: login.php");
    exit;
}

$data = pg_query(
    $conn,
    "SELECT 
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
    ON b.id_kategori=k.id_kategori
    WHERE b.stok > 0
    ORDER BY b.judul
    "
);

?>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Cover</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php while ($d = pg_fetch_assoc($data)) { ?>
            <tr>
                <td>
                    <img
                        src="upload/<?= $d['cover']; ?>"
                        width="70">
                </td>
                <td><?= htmlspecialchars($d['judul']); ?></td>
                <td><?= htmlspecialchars($d['penulis']); ?></td>
                <td><?= htmlspecialchars($d['nama_kategori']); ?></td>
                <td><?= $d['stok']; ?></td>
                <td>
                    <a
                        href="pinjam.php?id=<?= $d['id_buku']; ?>"
                        class="btn btn-primary">
                        Pinjam
                    </a>

                </td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
<?php
$content = ob_get_clean();
$title = "Buku";
require 'layout.php';
