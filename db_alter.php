<?php
$k = mysqli_connect('localhost', 'root', '', 'db_dapur_mbg');
if(!$k) die('Connection failed: ' . mysqli_connect_error());

$queries = [
    "ALTER TABLE petugas ADD COLUMN no_telepon VARCHAR(20) NULL",
    "ALTER TABLE petugas ADD COLUMN status VARCHAR(20) DEFAULT 'Aktif'",
    "ALTER TABLE petugas ADD COLUMN catatan TEXT NULL",
    "ALTER TABLE unit_dapur ADD COLUMN provinsi VARCHAR(50)",
    "ALTER TABLE unit_dapur ADD COLUMN kabupaten VARCHAR(50)",
    "ALTER TABLE unit_dapur ADD COLUMN kecamatan VARCHAR(50)",
    "ALTER TABLE unit_dapur ADD COLUMN kelurahan VARCHAR(50)",
    "ALTER TABLE unit_dapur ADD COLUMN penanggung_jawab VARCHAR(100)",
    "ALTER TABLE unit_dapur ADD COLUMN no_telepon VARCHAR(20)",
    "ALTER TABLE unit_dapur ADD COLUMN status VARCHAR(20) DEFAULT 'Aktif'",
    "ALTER TABLE bahan ADD COLUMN stok_minimum INT DEFAULT 0",
    "ALTER TABLE bahan ADD COLUMN deskripsi TEXT NULL",
    "ALTER TABLE bahan ADD COLUMN status VARCHAR(20) DEFAULT 'Aktif'"
];

foreach($queries as $q) {
    if(!mysqli_query($k, $q)) {
        echo 'Error on: ' . $q . ' -> ' . mysqli_error($k) . "\n";
    } else {
        echo 'Success: ' . $q . "\n";
    }
}
?>
