<div class="p-3 col-md-6">
	<h3 class="mb-5">Add New Maintenance</h3>

	<form method="POST" action="maintenance_save.php">
		<div class="mb-3">
			<label for="no_transaksi" class="form-label">
				No Transaksi
			</label>
			<?php
				$qr = mysqli_query($conn, "SELECT * FROM maintenance 
					ORDER BY no_transaksi DESC LIMIT 1");
				while($row = mysqli_fetch_array($qr)){
					$old_notrans = $row["no_transaksi"];
				}
				$split = substr($old_notrans, -3) + 1;
				$new_notrans = "TR".sprintf("%03d",$split);
			?>
			<input type="text" name="no_transaksi" id="no_transaksi" 
				class="form-control" placeholder="Isi No Transaksi di sini" 
				value="<?=$new_notrans?>">
		</div>
		<div class="mb-3">
			<label for="pelanggan_id" class="form-label">Pelanggan</label>
			<select class="form-select" name="pelanggan_id" id="pelanggan_id">
				<?php
					$qr_pl = mysqli_query($conn, "SELECT * FROM pelanggan");
					while($row_pl = mysqli_fetch_array($qr_pl)){
				?>
				<option value="<?=$row_pl["pelanggan_id"]?>">
					<?=$row_pl["nama_pelanggan"]?>
				</option>
				<?php
					}
				?>
			</select>
		</div>
		<div class="mb-3">
			<label class="form-label">Tanggal Maintenance</label>
			<div class="row">
				<div class="col">
					<select class="form-select" name="tanggal">
						<option disabled selected>--Tanggal--</option>
						<?php
							for($tgl=1;$tgl<=31;$tgl++){
						?>
						<option value="<?=$tgl;?>"><?=$tgl;?></option>
						<?php
							}
						?>
					</select>
				</div>
				<div class="col">
					<select class="form-select" name="bulan">
						<option disabled selected>--Bulan--</option>
						<?php
							$ar_bln = array("Januari","Februari","Maret","April",
								"Mei","Juni","Juli","Agustus","September",
								"Oktober","November","Desember");
							for($bln=0;$bln<=11;$bln++){
						?>
						<option value="<?=$bln+1?>"><?=$ar_bln[$bln]?></option>
						<?php } ?>
					</select>
				</div>
				<div class="col">
					<input class="form-control" type="number" name="tahun" placeholder="Tahun" min="1970">
				</div>
				<div class="mb-3">
					<label for="teknisi_id" class="form-label">Teknisi</label>
					<select name="teknisi_id" class="form-select" id="teknisi_id">
					<?php
						$qr_tk = mysqli_query($conn,"SELECT * FROM teknisi");
						while($row_tk = mysqli_fetch_array($qr_tk)){
					?>
						<option value="<?=$row_tk["teknisi_id"]?>">
							<?=$row_tk["nama_teknisi"]?>
						</option>
					<?php
						}
					?>
					</select>
				</div>
				<div class="mb-3">
					<label class="form-label" for="keluhan">Keluhan</label>
					<input type="text" name="keluhan" id="keluhan" class="form-control" placeholder="Isi Keluhan di sini">
				</div>
				<div class="mb-3">
					<label class="form-label" for="biaya_adm">Biaya Admin</label>
					<input type="number" name="biaya_adm" id="biaya_adm" class="form-control">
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