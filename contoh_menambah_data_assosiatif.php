<?php
echo "\n=== MENAMBAHKAN DATA BARU DENGAN KEY BARU ===\n";

$siswa = [
    "nama" => "Andi",
    "kelas" => "XI RPL",
    "umur" => 17
];

$siswa["alamat"] = "Makassar";

print_r($siswa);

echo "\n=== MENAMBAHKAN BEBERAPA DATA BARU ===\n";

$siswa = [
    "nama" => "Andi",
    "kelas" => "XI RPL"
];

$siswa["umur"] = 17;
$siswa["alamat"] = "Makassar";
$siswa["jurusan"] = "Rekayasa Perangkat Lunak";

print_r($siswa);
?>