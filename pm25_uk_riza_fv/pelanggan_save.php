<?php
	include("koneksi.php");
	$pelanggan_id = $_POST["pelanggan_id"];
	$nama_pelanggan = $_POST["nama_pelanggan"];
	$tanggal_lahir = $_POST["tanggal_lahir"];
	$jenis_kelamin = $_POST["jenis_kelamin"];
	$alamat = $_POST["alamat"];

	mysqli_query($conn, "INSERT INTO pelanggan VALUES ('$pelanggan_id',
		'$nama_pelanggan','$tanggal_lahir','$jenis_kelamin','$alamat')");

	header('Location: index.php?page=data_pelanggan');
?>