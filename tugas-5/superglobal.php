<h3>Form GET</h3>
<form method="GET">
    Masukkan angka: <input type="number" name="angka_get">
    <button type="submit">Kirim GET</button>
</form>

<h3>Form POST</h3>
<form method="POST">
    Masukkan angka: <input type="number" name="angka_post">
    <button type="submit">Kirim POST</button>
</form>

<?php
if (isset($_GET['angka_get'])) {
    echo "Angka dari GET: " . $_GET['angka_get'] . "<br>";
}

if (isset($_POST['angka_post'])) {
    echo "Angka dari POST: " . $_POST['angka_post'] . "<br>";
}
?>
