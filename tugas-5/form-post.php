<form action="" method="POST">
    Nama: <input type="text" name="nama">
    <button type="submit">Kirim</button>
</form>

<?php
if (isset($_POST['nama'])) {
    echo "Halo, " . $_POST['nama'];
}
?>
