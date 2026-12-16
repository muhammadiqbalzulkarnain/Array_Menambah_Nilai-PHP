<?php
$produk = [
    [
        "nama" => "Buku",
        "harga" => 5000
    ],
    [
        "nama" => "Pulpen",
        "harga" => 3000
    ]
];

$produk[] = [
    "nama" => "Penghapus",
    "harga" => 2000
];

foreach ($produk as $p) {
    echo "Nama Produk: " . $p["nama"] . "\n";
    echo "Harga: Rp" . $p["harga"] . "\n\n";
}
?>