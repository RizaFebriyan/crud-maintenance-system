<?php
	$teknisi_id = $_GET['id'];
	$qr = mysqli_query($conn, "SELECT * FROM teknisi WHERE teknisi_id = '$teknisi_id'" );
	while ($row = mysqli_fetch_array($qr)) {
		$teknisi_id = $row['teknisi_id'];
		$nama_teknisi = $row['nama_teknisi'];
		$bidang_id = $row['bidang_id'];
	}
?>
<div class="p-3 col-md-6">
	<h3 class="mb-5">Edit Teknisi</h3>

	<form method="POST" action="teknisi_update.php">
		<div class="mb-3">
			<label for="teknisi_id" class="form-label">
				ID Teknisi
			</label>
			<input type="text" name="teknisi_id" id="teknisi_id" 
				class="form-control" placeholder="Isi ID Teknisi di sini" 
				value="<?=$teknisi_id?>" readonly>
		</div>
		<div class="mb-3">
			<label for="teknisi_id" class="form-label">Nama Teknisi</label>
			<input type="text" name="nama_teknisi" id="nama_teknisi" class="form-control" value="<?=$nama_teknisi?>">
		</div>
		<div class="mb-3">
			<div class="row">
				<div class="mb-3">
					<label class="form-label" for="bidang_id">Bidang</label>
					<select class="form-select" name="bidang_id" id="bidang_id">
						<?php
							$qr_bd = mysqli_query($conn,"SELECT * FROM bidang");
							while($row_bd = mysqli_fetch_array($qr_bd)){
						?>
						<option <?=$bidang_id==$row_bd["bidang_id"]?'selected':''?> value="<?=$row_bd["bidang_id"]?>" >
							<?=$row_bd["nama_bidang"]?>
						</option>
						<?php
							}
						?>
					</select>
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