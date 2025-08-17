<?php
	include("koneksi.php");
	$pelanggan_id = $_GET['id'];
	mysqli_query($conn, "DELETE FROM pelanggan WHERE pelanggan_id = '$pelanggan_id'");
	header("Location: index.php?page=data_pelanggan");
?>