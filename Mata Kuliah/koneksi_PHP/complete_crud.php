<?php
include 'conect_php_mysql.php';

// CRUD Operations untuk kedua tabel
if (isset($_POST['add_series'])) {
    $stmt = $conn ->prepare("INSERT INTO series (series_description) VALUES (?)");
    $stmt->bind_param("s", $_POST['series_description']);
    $stmt->execute();
}

if (isset($_POST['add_book'])) {
    $stmt = $conn->prepare("INSERT INTO books (book_title, series_id, year_published) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $_POST['book_title'], $_POST['series_id'], $_POST['year_published']);
    $stmt->execute();
}
?>

<!-- Form Tambah Series -->
<form method="POST" style="margin-bottom: 20px; padding: 10px; border: 1px solid #ccc;">
    <h3>Tambah Series Baru</h3>
    <input type="text" name="series_description" placeholder="Nama Series" required>
    <button type="submit" name="add_series">Tambah Series</button>
</form>

<!-- Form Tambah Buku -->
<form method="POST" style="margin-bottom: 20px; padding: 10px; border: 1px solid #ccc;">
    <h3>Tambah Buku Baru</h3>
    <input type="text" name="book_title" placeholder="Judul Buku" required><br>
    <select name="series_id" required>
        <option value="">- Pilih Series -</option>
        <?php 
        $series = mysqli_query($conn, "SELECT * FROM series");
        while($s = mysqli_fetch_assoc($series)): ?>
            <option value="<?= $s['series_id'] ?>"><?= $s['series_description'] ?></option>
        <?php endwhile; ?>
    </select><br>
    <input type="number" name="year_published" placeholder="Tahun Terbit" required><br>
    <button type="submit" name="add_book">Tambah Buku</button>
</form>

<!-- Tampilkan Data Gabungan -->
<?php include 'show_joined_data.php'; ?>

<?php mysqli_close($conn); ?>