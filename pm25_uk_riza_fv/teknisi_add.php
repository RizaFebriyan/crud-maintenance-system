<div class="p-3 col-md-6">
	<h3 class="mb-5">Add New Technician</h3>
	<form method="POST" action="teknisi_save.php">
		<div class="mb-3">
			<label for="teknisi_id" class="form-label">ID Teknisi</label>
			<?php
				$qr = mysqli_query($conn, "SELECT * FROM teknisi 
					ORDER BY teknisi_id DESC LIMIT 1");
				while($row = mysqli_fetch_array($qr)){
					$old_idtk = $row["teknisi_id"];
				}
				$split = substr($old_idtk, -3) + 1;
				$new_idtk = "TK.".sprintf("%03d",$split);
			?>
			<input type="text" name="teknisi_id" id="teknisi_id" class="form-control" value="<?=$new_idtk?>">
		</div>
		<div class="mb-3">
			<label class="form-label" for="nama_teknisi">Nama Teknisi</label>
			<input type="text" name="nama_teknisi" id="nama_teknisi" class="form-control" placeholder="Isi Nama Teknisi">
		</div>
		<div class="mb-3">
			<label class="form-label" for="bidang_id">Bidang</label>
			<select class="form-select" name="bidang_id" id="bidang_id">
				<?php
						$qr_bd = mysqli_query($conn,"SELECT * FROM bidang");
						while($row_bd = mysqli_fetch_array($qr_bd)){
				?>
				<option value="<?=$row_bd["bidang_id"]?>">
					<?=$row_bd["nama_bidang"]?>
				</option>
				<?php
					}
				?>
			</select>
		</div>
		<div class="mt-4">
			<input type="submit" name="submit" value="SIMPAN" id="submit" class="btn btn-primary me-3">
			<input type="reset" name="reset" value="BATAL" id="reset" class="btn btn-danger">
		</div>
	</form>
</div>