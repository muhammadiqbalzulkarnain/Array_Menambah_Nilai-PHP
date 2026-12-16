<?php
echo "\n=== CONTOH ARRAY TERINDEKS ===\n";

$buah = ["Apel", "Jeruk"];

$buah[] = "Mangga";
$buah[] = "Pisang";

foreach ($buah as $b) {
    echo $b . "\n";
}

echo "\n=== CONTOH ARRAY ASSOSIATIF ==\n";

$siswa = [
    "nama" => "Andi",
    "kelas" => "XI RPL"
];

$siswa["umur"] = 17;

foreach ($siswa as $key => $value) {
    echo $key . " : " . $value . "\n";
}

echo "\n=== CONTOH ARRAY MULTIDIMENSI ===\n";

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

foreach ($daftarSiswa as $siswa) {
    echo "Nama: " . $siswa["nama"] . "\n";
    echo "Kelas: " . $siswa["kelas"] . "\n\n";
}
?>