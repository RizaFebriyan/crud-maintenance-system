<div class="p-3 col-md-6">
	<h3 class="mb-5">Add New Customer</h3>
	<form method="POST" action="pelanggan_save.php">
		<div class="mb-3">
			<label for="pelanggan_id" class="form-label">ID Pelanggan</label>
			<?php
				$qr = mysqli_query($conn, "SELECT * FROM pelanggan 
					ORDER BY pelanggan_id DESC LIMIT 1");
				while($row = mysqli_fetch_array($qr)){
					$old_idpl = $row["pelanggan_id"];
				}
				$split = substr($old_idpl, -3) + 1;
				$new_idpl = "PS.".sprintf("%03d",$split);
			?>
			<input type="text" name="pelanggan_id" id="pelanggan_id" class="form-control" value="<?=$new_idpl?>">
		</div>
		<div class="mb-3">
			<label class="form-label" for="nama_pelanggan">Nama Pelanggan</label>
			<input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control" placeholder="Isi Nama Pelanggan">
		</div>
		<div class="mb-3">
			<label class="form-label" for="tanggal_lahir">Tanggal Lahir</label>
			<input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control">
		</div>
		<div class="mb-3">
			<label class="form-label" for="jenis_kelamin">Jenis Kelamin</label>
			<select class="form-select" name="jenis_kelamin" id="jenis_kelamin">
				<option value="">-- Pilih Jenis Kelamin --</option>
				<option value="Laki - laki">Laki - laki</option>
				<option value="Perempuan">Perempuan</option>
			</select>
		</div>
		<div class="mb-3">
			<label class="form-label" for="alamat">Alamat</label>
			<input type="text" name="alamat" id="alamat" class="form-control">
		</div>
		<div class="mt-4">
			<input type="submit" name="submit" value="SIMPAN" id="submit" class="btn btn-primary me-3">
			<input type="reset" name="reset" value="BATAL" id="reset" class="btn btn-danger">
		</div>
	</form>
</div>