<?php

require_once __DIR__ . '/helpers/functions.php';

?>

<!DOCTYPE html>
<html>
<head>
    <title>Demo Functions</title>
</head>
<body>

<h2>Demo Fungsi PHP Modular</h2>

<h3>1. Format Rupiah</h3>
<?php
echo formatRupiah(150000);
?>

<h3>2. Hitung Diskon</h3>
<?php
$diskon = hitungDiskon(200000, 10);
echo formatRupiah($diskon);
?>

<h3>3. Validasi Email</h3>
<?php
$email = "user@gmail.com";

if (validasiEmail($email)) {
    echo "Email valid";
} else {
    echo "Email tidak valid";
}
?>

<h3>4. Ringkas Teks</h3>
<?php
$teks = "PHP adalah bahasa pemrograman yang digunakan untuk membuat website dinamis.";

echo ringkasTeks($teks, 30);
?>

</body>
</html>