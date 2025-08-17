<?php
	include("koneksi.php");
	$no_transaksi = $_POST["no_transaksi"];
	$pelanggan_id = $_POST["pelanggan_id"];
	$tanggal_maintenance = $_POST["tahun"]."-".$_POST["bulan"]."-".$_POST["tanggal"];
	$teknisi_id = $_POST["teknisi_id"];
	$keluhan = $_POST["keluhan"];
	$biaya_adm = $_POST["biaya_adm"];

	mysqli_query($conn, "INSERT INTO maintenance VALUES ('$no_transaksi',
		'$pelanggan_id','$tanggal_maintenance','$teknisi_id','$keluhan',$biaya_adm)");

	header('Location: index.php?page=maintenance_list');
?>