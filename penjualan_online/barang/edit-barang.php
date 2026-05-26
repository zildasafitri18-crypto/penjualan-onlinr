<?php
include("../koneksi.php");

if(!isset($_GET['kode_brg'])){
    header('Location: data-barang.php');
    exit;
}

$kode = $_GET['kode_brg'];

$sql = "SELECT * FROM barang WHERE kode_brg='$kode'";
$query = mysqli_query($db, $sql);
$barang = mysqli_fetch_assoc($query);

if(mysqli_num_rows($query) < 1){
    die("data tidak ditemukan..");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Edit Barang</title>
</head>
<body>

<h3>Form Edit Barang</h3>

<form action="proses-edit-barang.php" method="post">
    <input type="hidden" name="kode_lama" value="<?= $barang['kode_brg']; ?>">

    <p>
        <label>Kode Barang</label>
        <input type="text" name="kode_brg" value="<?= $barang['kode_brg']; ?>">
    </p>

    <p>
        <label>Nama Barang</label>
        <input type="text" name="nama_brg" value="<?= $barang['nama_brg']; ?>">
    </p>

    <p>
        <label>Merk</label>
        <input type="text" name="merk" value="<?= $barang['merk']; ?>">
    </p>

    <p>
        <label>Harga</label>
        <input type="number" name="harga" value="<?= $barang['harga']; ?>">
    </p>

    <p>
        <label>Jumlah</label>
        <input type="number" name="jumlah" value="<?= $barang['jumlah']; ?>">
    </p>

    <p>
        <button type="submit" name="simpan">Simpan</button>
    </p>
</form>

</body>
</html>