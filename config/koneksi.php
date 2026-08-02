<?php 

$conn = pg_connect("
    host=localhost
    port=5432
    dbname=perpus_db
    user=postgres
    password=postgres
");

if(!$conn){
    echo 'Gagal Terhubung';
}

?>