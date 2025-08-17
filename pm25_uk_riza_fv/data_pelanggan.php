<div class="p-3">
<h3>Pelanggan / Customers</h3>
<a class="btn btn-primary mt-5 mb-3" href="index.php?page=pelanggan_add">
	Tambah Data
</a>
<table class="table border">
	<thead class="table-success">
		<tr>
			<th scope="col" class="p-3">No</th>
			<th scope="col" class="p-3">ID Pelanggan</th>
			<th scope="col" class="p-3">Nama Pelanggan</th>
			<th scope="col" class="p-3">Tanggal Lahir</th>
			<th scope="col" class="p-3">Jenis Kelamin</th>
			<th scope="col" class="p-3">Alamat</th>
			<th scope="col" class="p-3">Action</th>
		</tr>
	</thead>
<tbody>
<?php
	$no = 0;
	$qr = mysqli_query($conn,"SELECT * FROM pelanggan
		ORDER BY pelanggan_id");
	while ($row = mysqli_fetch_array($qr)) {
		$no++;
?>
	<tr>
		<td><?=$no?></td>
		<td><?=$row["pelanggan_id"]?></td>
		<td><?=$row["nama_pelanggan"]?></td>
		<td><?=$row["tanggal_lahir"]?></td>
		<td><?=$row["jenis_kelamin"]?></td>
		<td><?=$row["alamat"]?></td>
		<td style="width: 115px;">
		<a class="btn btn-warning" href="index.php?page=pelanggan_edit&id=<?=$row["pelanggan_id"]?>">
			&#9998;
		</a>
		<a class="btn btn-danger" onclick="return confirm('Yakin Ingin Menghapus?')" 
			href="pelanggan_delete.php?id=<?=$row["pelanggan_id"]?>">
		&#x1F5D1;
		</a>
		</td>
	</tr>
<?php } ?>
</tbody>
</table>
</div>