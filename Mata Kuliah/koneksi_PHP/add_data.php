<?php
include 'conect_php_mysql.php';

$series_query = "SELECT * FROM series";
$series_result = mysqli_query($conn, $series_query);

// Proses tambah buku
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_book'])) {
    $book_title = $_POST['book_title'];
    $series_id = $_POST['series_id'];
    $year_published = $_POST['year_published'];
    
    // Prepared statement
    $stmt = $conn->prepare("INSERT INTO books (book_title, series_id, year_published) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $book_title, $series_id, $year_published);
    
    if ($stmt->execute()) {
        echo "<script>alert('Buku berhasil ditambahkan!');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}
?>

<form method="POST">
    <h3>Tambah Buku Baru</h3>
    
    <label>Judul Buku:</label><br>
    <input type="text" name="book_title" required><br><br>
    
    <label>Series:</label><br>
    <select name="series_id" required>
        <option value="">- Pilih Series -</option>
        <?php while($series = mysqli_fetch_assoc($series_result)): ?>
            <option value="<?= $series['series_id'] ?>">
                <?= $series['series_description'] ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>
    
    <label>Tahun Terbit:</label><br>
    <input type="number" name="year_published" required><br><br>
    
    <button type="submit" name="add_book">Tambah Buku</button>
</form>