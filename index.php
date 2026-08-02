<?php
session_start();
ob_start();

require_once __DIR__ . "/config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

?>

<div>
    <h1>Selamat Datang</h1>
    <p>Ini halaman home.</p>
</div>

<?php
$content = ob_get_clean();
$title = "Home";
require 'layout.php';
