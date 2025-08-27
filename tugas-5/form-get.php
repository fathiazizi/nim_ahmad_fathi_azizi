<form action="" method="GET">
    Nama: <input type="text" name="nama">
    <button type="submit">Kirim</button>
</form>

<?php
if (isset($_GET['nama'])) {
    echo "Halo, " . $_GET['nama'];
}
?>
