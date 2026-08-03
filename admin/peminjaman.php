<?php
session_start();
ob_start();
require_once  __DIR__ . "/../config/koneksi.php";

// ACC / Tolak
if (isset($_GET['aksi']) && isset($_GET['id_peminjaman'])) {

    $id = $_GET['id_peminjaman'];

    if ($_GET['aksi'] == "acc") {
        $status = "Disetujui";
    } elseif ($_GET['aksi'] == "tolak") {
        $status = "Ditolak";
    }

    pg_query_params(
        $conn,
        "UPDATE peminjaman SET status = $1 WHERE id_peminjaman = $2",
        array($status, $id)
    );

    header("Location: peminjaman.php");
    exit;
}

// Menampilkan data
$data = pg_query($conn, "
    SELECT
        p.id_peminjaman,
        u.nama,
        b.judul,
        p.tanggal_pinjam,
        p.tanggal_kembali,
        p.status
    FROM peminjaman p
    JOIN users u
        ON p.id_user = u.id_user
    JOIN buku b
        ON p.id_buku = b.id_buku
    ORDER BY p.id_peminjaman DESC
");
?>

<div class="container-fluid mt-4">

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="bi bi-book"></i> Data Peminjaman Buku
            </h4>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th width="170">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = pg_fetch_assoc($data)) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama']); ?></td>
                                <td><?= htmlspecialchars($row['judul']); ?></td>
                                <td><?= date('d-m-Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                <td><?= date('d-m-Y', strtotime($row['tanggal_kembali'])); ?></td>
                                <td>
                                    <?php
                                    if ($row['status'] == "Pending") {
                                        echo '<span class="badge bg-warning text-dark">Pending</span>';
                                    } elseif ($row['status'] == "Disetujui") {
                                        echo '<span class="badge bg-success">Disetujui</span>';
                                    } else {
                                        echo '<span class="badge bg-danger">Ditolak</span>';
                                    }
                                    ?>
                                </td>

                                <td>
                                    <?php if ($row['status'] == "Pending") { ?>
                                        <a
                                            href="?aksi=acc&id_peminjaman=<?= $row['id_peminjaman']; ?>"
                                            class="btn btn-success btn-sm"
                                            onclick="return confirm('Setujui peminjaman ini?')">
                                            <i class="bi bi-check-circle"></i>
                                            ACC
                                        </a>
                                        <a
                                            href="?aksi=tolak&id_peminjaman=<?= $row['id_peminjaman']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Tolak peminjaman ini?')">
                                            <i class="bi bi-x-circle"></i>
                                            Tolak
                                        </a>
                                    <?php } else { ?>
                                        <span class="text-muted">Selesai</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'peminjaman';
require 'layout.php';
