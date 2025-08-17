<?php
	include("koneksi.php");
	$teknisi_id = $_POST["teknisi_id"];
	$nama_teknisi = $_POST["nama_teknisi"];
	$bidang_id = $_POST["bidang_id"];

    mysqli_query($conn,"UPDATE teknisi SET nama_teknisi='$nama_teknisi',bidang_id='$bidang_id' WHERE teknisi_id='$teknisi_id'");

    header("Location: index.php?page=data_teknisi");
?>