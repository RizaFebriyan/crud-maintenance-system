<!DOCTYPE html>
<html>
<head>
	<title>Aplikasi Maintenance v1.0</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body class="bg-body-tertiary">
<?php
	include("koneksi.php");
	$inc = "dashboard.php";
	$p1 = "active";
	$p2 = "";
	$p3 = "";
	$p4 = "";
	@$page = $_GET['page'];
	if($page == "maintenance_list"){
		$inc = "maintenance_list.php";
		$p1 = "";
		$p2 = "active";
		$p3 = "";
		$p4 = "";
	}elseif($page == "maintenance_add"){
		$inc = "maintenance_add.php";
		$p1 = "";
		$p2 = "active";
		$p3 = "";
		$p4 = "";
	}elseif($page == "maintenance_edit"){
		$inc = "maintenance_edit.php";
		$p1 = "";
		$p2 = "active";
		$p3 = "";
		$p4 = "";
	}elseif($page == "data_pelanggan"){
		$inc = "data_pelanggan.php";
		$p1 = "";
		$p2 = "";
		$p3 = "active";
		$p4 = "";
	}elseif($page == "pelanggan_add"){
		$inc = "pelanggan_add.php";
		$p1 = "";
		$p2 = "";
		$p3 = "active";
		$p4 = "";
	}elseif($page == "pelanggan_edit"){
		$inc = "pelanggan_edit.php";
		$p1 = "";
		$p2 = "";
		$p3 = "";
		$p3 = "active";
		$p4 = "";
	}elseif ($page == "data_teknisi") {
		$inc = "data_teknisi.php";
		$p1 = "";
		$p2 = "";
		$p3 = "";
		$p3 = "";
		$p4 = "active";
	}elseif ($page == "teknisi_add") {
		$inc = "teknisi_add.php";
		$p1 = "";
		$p2 = "";
		$p3 = "";
		$p3 = "";
		$p4 = "active";
	}elseif ($page == "teknisi_edit") {
		$inc = "teknisi_edit.php";
		$p1 = "";
		$p2 = "";
		$p3 = "";
		$p3 = "";
		$p4 = "active";
	}
	include("navbar.php");
?>
<!-- START CONTENTS-->
<div class="container mt-3 border rounded p-3 bg-white shadow w-auto">
	<?php
		include($inc);
	?>
</div>
<!-- END CONTENTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>