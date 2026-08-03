<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Checkout</title>

<style>

body{
    font-family:Arial, Helvetica, sans-serif;
    background:#f5f5f5;
}

.container{
    width:500px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

input, textarea, select{

    width:100%;
    padding:12px;
    margin-top:8px;
    margin-bottom:20px;
    border:1px solid #ccc;
    border-radius:6px;

}

button{

    width:100%;
    padding:15px;
    background:#ff6600;
    color:white;
    border:none;
    border-radius:8px;
    font-size:18px;
    cursor:pointer;

}

button:hover{

    background:#e65c00;

}

h2{

    color:#222;

}

</style>

</head>
<body>

<div class="container">

<h2>Checkout Pesanan</h2>

<form action="proses.php" method="POST">

<label>Nama</label>
<input type="text" name="nama" required>

<label>No HP</label>
<input type="text" name="hp" required>

<label>Alamat</label>
<textarea name="alamat" required></textarea>

<label>Level Pedas</label>

<select name="level">
    <option>1</option>
    <option>2</option>
    <option>3</option>
    <option>4</option>
    <option>5</option>
</select>

<label>Jumlah</label>

<input type="number" name="jumlah" value="1">

<label>Catatan</label>

<textarea name="catatan"></textarea>

<input type="hidden" name="produk" value="Ayam Geprek Original">
<input type="hidden" name="harga" value="20000">

<button type="submit">
Buat Pesanan
</button>

</form>

</div>

</body>
</html>