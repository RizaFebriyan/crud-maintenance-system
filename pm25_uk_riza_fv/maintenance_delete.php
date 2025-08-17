<?php
	include("koneksi.php");
	$no_transaksi = $_GET['id'];
	mysqli_query($conn, "DELETE FROM maintenance WHERE no_transaksi = '$no_transaksi'");
	header("Location: index.php?page=maintenance_list");
?>