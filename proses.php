<?php

$nama = $_POST['nama'];
$hp = $_POST['hp'];
$alamat = $_POST['alamat'];
$produk = $_POST['produk'];
$harga = $_POST['harga'];
$level = $_POST['level'];
$jumlah = $_POST['jumlah'];
$catatan = $_POST['catatan'];

$total = $harga * $jumlah;

?>

<!DOCTYPE html>
<html>

<head>
<title>Pesanan Berhasil</title>

<style>

body{

font-family:Arial;
background:#f5f5f5;

}

.box{

width:500px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;

}

</style>

</head>

<body>

<div class="box">

<h2>Pesanan Anda</h2>

<p><b>Nama :</b> <?= $nama ?></p>

<p><b>No HP :</b> <?= $hp ?></p>

<p><b>Alamat :</b> <?= $alamat ?></p>

<p><b>Produk :</b> <?= $produk ?></p>

<p><b>Level Pedas :</b> <?= $level ?></p>

<p><b>Jumlah :</b> <?= $jumlah ?></p>

<p><b>Total :</b> Rp <?= number_format($total,0,",",".") ?></p>

</div>

</body>
</html>