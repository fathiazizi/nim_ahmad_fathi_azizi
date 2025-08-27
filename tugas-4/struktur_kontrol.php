<?php
$nilai = 75;

// if
if ($nilai > 60) {
    echo "Lulus\n";
}

// if-else
if ($nilai > 80) {
    echo "Nilai Bagus\n";
} else {
    echo "Nilai Cukup\n";
}

// if-elseif-else
if ($nilai >= 90) {
    echo "A\n";
} elseif ($nilai >= 75) {
    echo "B\n";
} else {
    echo "C\n";
}

// switch-case
$hari = "Senin";

switch ($hari) {
    case "Senin":
        echo "Hari kerja\n";
        break;
    case "Sabtu":
    case "Minggu":
        echo "Hari libur\n";
        break;
    default:
        echo "Hari tidak dikenal\n";
        break;
}
?>
