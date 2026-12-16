<?php
echo "\n=== MENAMBAHKAN DATA BARU KE ARRAY MULTIDIMENSI ===\n";

$daftarSiswa = [
    [
        "nama" => "Andi",
        "kelas" => "XI RPL"
    ],
    [
        "nama" => "Budi",
        "kelas" => "XI TKJ"
    ]
];

$daftarSiswa[] = [
    "nama" => "Citra",
    "kelas" => "XI MM"
];

print_r($daftarSiswa);
?>