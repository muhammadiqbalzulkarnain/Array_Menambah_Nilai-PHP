<?php
echo "\n=== MENAMBAHKAN SATU DATA ===\n";

$buah = ["Apel", "Jeruk", "Mangga"];

$buah[] = "Pisang";


print_r($buah);

echo "\n=== MENAMBAHKAN LEBIH DARI SATU DATA ===\n";

$buah = ["Apel", "Jeruk"];

$buah[] = "Mangga";
$buah[] = "Pisang";
$buah[] = "Anggur";

print_r($buah);
?>