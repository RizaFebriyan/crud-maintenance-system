<?php
	$pelanggan_id = $_GET['id'];
	$qr = mysqli_query($conn, "SELECT * FROM pelanggan WHERE pelanggan_id = '$pelanggan_id'");
	while ($row = mysqli_fetch_array($qr)) {
		$pelanggan_id = $row['pelanggan_id'];
		$nama_pelanggan = $row['nama_pelanggan'];
		$tanggal_lahir = $row['tanggal_lahir'];
		$jenis_kelamin = $row['jenis_kelamin'];
		$alamat = $row['alamat'];
	}
?>
<div class="p-3 col-md-6">
	<h3 class="mb-5">Edit Pelanggan</h3>

	<form method="POST" action="pelanggan_update.php">
		<div class="mb-3">
			<label for="pelanggan_id" class="form-label">
				ID Pelanggan
			</label>
			<input type="text" name="pelanggan_id" id="pelanggan_id" 
				class="form-control" placeholder="Isi ID Pelanggan di sini" 
				value="<?=$pelanggan_id?>" readonly>
		</div>
		<div class="mb-3">
			<label for="nama_pelanggan" class="form-label">Pelanggan</label>
			<input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control" value="<?=$nama_pelanggan?>">
		</div>
		<div class="mb-3">
			<label class="form-label">Tanggal Lahir</label>
			<input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" value="<?=$tanggal_lahir?>">
			<div class="row">
				<div class="mb-3">
					<label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
					<select name="jenis_kelamin" class="form-select" id="jenis_kelamin">
					<?php
						$qr_pl = mysqli_query($conn,"SELECT DISTINCT jenis_kelamin FROM pelanggan");
						while($row_pl = mysqli_fetch_array($qr_pl)){
					?>
						<option <?=$jenis_kelamin==$row_pl["jenis_kelamin"]?'selected':''?> value="<?=$row_pl["jenis_kelamin"]?>">
							<?=$row_pl["jenis_kelamin"]?>
						</option>
					<?php
						}
					?>
					</select>
				</div>
				<div class="mb-3">
					<label class="form-label" for="alamat">Alamat</label>
					<input type="text" name="alamat" id="alamat" class="form-control" placeholder="Isi Alamat di sini" value="<?=$alamat?>">
				</div>
				<div class="mt-4">
					<input type="submit" name="submit" value="SIMPAN" id="submit" class="btn btn-primary me-3">
					<input type="reset" name="reset" value="BATAL" id="reset" 
					class="btn btn-danger">
				</div>
			</div>
		</div>
	</form>
</div>