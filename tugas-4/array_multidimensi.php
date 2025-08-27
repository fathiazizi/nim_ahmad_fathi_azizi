<?php
$mahasiswa = [
    ["nama" => "Adit", "umur" => 20],
    ["nama" => "Budi", "umur" => 22],
];

foreach ($mahasiswa as $mhs) {
    echo "Nama: " . $mhs["nama"] . ", Umur: " . $mhs["umur"] . "\n";
}
?>
