<div class="p-3">
<h3>List Data Maintenance</h3>
<a class="btn btn-primary mt-5 mb-3" href="index.php?page=maintenance_add">
	Tambah Data
</a>
<table class="table border">
	<thead class="table-success">
		<tr>
			<th scope="col" class="p-3">No</th>
			<th scope="col" class="p-3">No Transaksi</th>
			<th scope="col" class="p-3">Tanggal</th>
			<th scope="col" class="p-3">Nama Pelanggan</th>
			<th scope="col" class="p-3">Usia</th>
			<th scope="col" class="p-3">Jenis Kelamin</th>
			<th scope="col" class="p-3">Keluhan</th>
			<th scope="col" class="p-3">Bidang</th>
			<th scope="col" class="p-3">Nama Teknisi</th>
			<th scope="col" class="p-3">Biaya Admin</th>
			<th scope="col" class="p-3">Action</th>
		</tr>
	</thead>
<tbody>
<?php
	$no = 0;
	$qr = mysqli_query($conn,"SELECT * FROM maintenance AS mt 
		INNER JOIN pelanggan AS pl ON mt.pelanggan_id = pl.pelanggan_id 
		INNER JOIN teknisi AS tk ON mt.teknisi_id = tk.teknisi_id 
		INNER JOIN bidang AS bd ON tk.bidang_id = bd.bidang_id 
		ORDER BY no_transaksi");
	while ($row = mysqli_fetch_array($qr)) {
		$no++;
		$dt1 = date_create("now");
		$dt2 = date_create($row["tanggal_lahir"]);
		$usia = date_diff($dt2,$dt1);
?>
	<tr>
		<td><?=$no?></td>
		<td><?=$row["no_transaksi"]?></td>
		<td><?=$row["tanggal_maintenance"]?></td>
		<td><?=$row["nama_pelanggan"]?></td>
		<td><?=$usia->format("%y")?> Tahun</td>
		<td><?=$row["jenis_kelamin"]?></td>
		<td><?=$row["keluhan"]?></td>
		<td><?=$row["nama_bidang"]?></td>
		<td><?=$row["nama_teknisi"]?></td>
		<td>Rp. <?=number_format($row["biaya_adm"])?></td>
		<td style="width: 115px;">
		<a class="btn btn-warning" href="index.php?page=maintenance_edit&id=<?=$row["no_transaksi"]?>">
			&#9998;
		</a>
		<a class="btn btn-danger" onclick="return confirm('Yakin Ingin Menghapus?')" 
			href="maintenance_delete.php?id=<?=$row["no_transaksi"]?>">
		&#x1F5D1;
		</a>
		</td>
	</tr>
<?php } ?>
</tbody>
</table>
</div>