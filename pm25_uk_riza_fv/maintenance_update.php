<?php
	include("koneksi.php");
	$no_transaksi = $_POST["no_transaksi"];
	$pelanggan_id = $_POST["pelanggan_id"];
	$tanggal_maintenance = $_POST["tahun"]."-".$_POST["bulan"]."-".$_POST["tanggal"];
	$teknisi_id = $_POST["teknisi_id"];
	$keluhan = $_POST["keluhan"];
	$biaya_adm = $_POST["biaya_adm"];

    mysqli_query($conn,"UPDATE maintenance SET pelanggan_id='$pelanggan_id',tanggal_maintenance='$tanggal_maintenance',
    teknisi_id='$teknisi_id',keluhan='$keluhan', biaya_adm=$biaya_adm WHERE no_transaksi='$no_transaksi'");

    header("Location: index.php?page=maintenance_list");
?>