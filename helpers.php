<?php

function konversiCelciusKeFahrenheit($c) {
    return ($c * 9/5) + 32;
}

?>

function tentukanStatusNilai($nilai) {
    if ($nilai >= 80) {
        return "A";
    } elseif ($nilai >= 70) {
        return "B";
    } elseif ($nilai >= 60) {
        return "C";
    } elseif ($nilai >= 50) {
        return "D";
    } else {
        return "E";
    }
}

function hitungTotal($harga, $jumlah) {
    return $harga * $jumlah;
}