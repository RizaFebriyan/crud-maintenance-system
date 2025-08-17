<?php
	include("koneksi.php");
	$teknisi_id = $_GET['id'];
	mysqli_query($conn, "DELETE FROM teknisi WHERE teknisi_id = '$teknisi_id'");
	header("Location: index.php?page=data_teknisi");
?>