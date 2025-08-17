<?php
    $qr = mysqli_query($conn,"SELECT * FROM teknisi as tk INNER JOIN bidang as bd 
        ON tk.bidang_id = bd.bidang_id") or die(mysqli_error($conn));
?>
<div class="p-3">
<h3>Teknisi</h3>
<a class="btn btn-primary mt-5 mb-3" href="index.php?page=teknisi_add">
	Tambah Data
</a>
<table class="table border">
	<thead class="table-success">
		<tr>
			<th scope="col" class="p-3">No</th>
			<th scope="col" class="p-3">ID Teknisi</th>
			<th scope="col" class="p-3">Nama Teknisi</th>
			<th scope="col" class="p-3">Bidang</th>
			<th scope="col" class="p-3">Action</th>
		</tr>
	</thead>
<tbody>
<?php
	$no = 0;
	while ($row = mysqli_fetch_array($qr)) {
		$no++;
?>
	<tr>
		<td><?=$no?></td>
		<td><?=$row["teknisi_id"]?></td>
		<td><?=$row["nama_teknisi"]?></td>
		<td><?=$row["nama_bidang"]?></td>
		<td style="width: 115px;">
		<a class="btn btn-warning" href="index.php?page=teknisi_edit&id=<?=$row["teknisi_id"]?>">
			&#9998;
		</a>
		<a class="btn btn-danger" onclick="return confirm('Yakin Ingin Menghapus?')" 
			href="teknisi_delete.php?id=<?=$row["teknisi_id"]?>">
		&#x1F5D1;
		</a>
		</td>
	</tr>
<?php } ?>
</tbody>
</table>
</div>