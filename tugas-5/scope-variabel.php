<?php
$globalVar = 10; // Global scope

function tampilkanNilai() {
    // Mengakses global variabel di dalam fungsi
    global $globalVar;

    $localVar = 5; // Local scope
    echo "Global: $globalVar<br>";
    echo "Local: $localVar<br>";
}

tampilkanNilai();
// echo $localVar; // Error: karena localVar hanya ada di dalam fungsi
?>
