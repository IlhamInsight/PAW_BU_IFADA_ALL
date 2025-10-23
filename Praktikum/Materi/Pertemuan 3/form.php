<div class="input-box">
	<div class="input-container">
		<label for="nama">Username</label>
		<input type="text" name="nama" id="nama" value="<?= $nama ?? ""?>">
	</div>

	<span class="eror"><?= $errors['nama'] ?? "" ?></span>

</div

<div class="input-box">
	<div class="input-container">
		<label for="umur">Masukkan Umur</label>
		<input type="text" name="umur" id="umur" value="<?= $umur ?? ""?>">
	</div>
	<span class="eror"><?= $errors['umur'] ?? "" ?></span>
</div

<div class="input-box">
	<div class="input-container">
		<input type="submit" name="submit" value="submit">
	</div>
</div>
