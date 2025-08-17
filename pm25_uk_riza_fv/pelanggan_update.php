<?php
	include("koneksi.php");
	$pelanggan_id = $_POST["pelanggan_id"];
	$nama_pelanggan = $_POST["nama_pelanggan"];
	$tanggal_lahir = $_POST["tanggal_lahir"];
	$jenis_kelamin = $_POST["jenis_kelamin"];
	$alamat = $_POST["alamat"];

    mysqli_query($conn,"UPDATE pelanggan SET nama_pelanggan='$nama_pelanggan',tanggal_lahir='$tanggal_lahir',jenis_kelamin='$jenis_kelamin',alamat='$alamat' WHERE pelanggan_id='$pelanggan_id'");

    header("Location: index.php?page=data_pelanggan");
?>