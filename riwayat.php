<?php
session_start();
ob_start();
require_once 'config/koneksi.php';

$data = pg_query_params(
    $conn,
    "SELECT
    p.*,
    b.judul
    FROM peminjaman p
    JOIN buku b
    ON p.id_buku=b.id_buku
    WHERE p.id_user=$1
    ORDER BY p.id_peminjaman DESC",
    array($_SESSION['id_user'])
);

?>

    <table class="table table-bordered">

        <thead class="table-dark">

            <tr>

                <th>No</th>
                <th>Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            <?php

            $no = 1;

            while ($d = pg_fetch_assoc($data)) {

            ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= htmlspecialchars($d['judul']); ?></td>

                    <td><?= $d['tanggal_pinjam']; ?></td>

                    <td><?= $d['tanggal_kembali']; ?></td>

                    <td>

                        <?php

                        if ($d['status'] == "Pending") {
                            echo "<span class='badge bg-warning'>Menunggu</span>";
                        } elseif ($d['status'] == "Disetujui") {
                            echo "<span class='badge bg-primary'>Disetujui</span>";
                        } else{
                            echo "<span class='badge bg-primary'>Ditolak</span>";
                        }

                        ?>

                    </td>

                </tr>

            <?php } ?>

        </tbody>

    </table>

<?php
$content = ob_get_clean();
$title = 'Riwayat';
require 'layout.php';