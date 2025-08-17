<?php
	include("koneksi.php");
	$teknisi_id = $_POST["teknisi_id"];
	$nama_teknisi = $_POST["nama_teknisi"];
	$bidang_id = $_POST["bidang_id"];

	mysqli_query($conn, "INSERT INTO teknisi VALUES ('$teknisi_id',
		'$nama_teknisi','$bidang_id')");

	header('Location: index.php?page=data_teknisi');
?>