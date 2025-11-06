<?php
include 'dbConnection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $db = connectDatabase();

    $stmt = $db->prepare("SELECT * FROM movies WHERE id = :id");
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $result = $stmt->execute();
    $movie = $result->fetchArray(SQLITE3_ASSOC);

    $db->close();
} else {
    echo ("Invalid movie ID.");
    header("Location: index.php");
    exit;

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Movie</title>
</head>
<body>
<h1>Update Movie</h1>

<?php if ($movie): ?>
    <form action="update_movie.php" method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($movie['id']); ?>">
        <label for="title">Title:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($movie['title']); ?>" required><br><br> <label for="genre">Genre:</label>
<!--        <select name="genre" id="genre">-->
<!--            <option value="--><?php //echo htmlspecialchars($movie['genre']); ?><!--">All genres</option>-->
<!--            <option value="--><?php //echo htmlspecialchars($movie['genre']); ?><!--">Action</option>-->
<!--            <option value="--><?php //echo htmlspecialchars($movie['genre']); ?><!--">Comedy</option>-->
<!--            <option value="--><?php //echo htmlspecialchars($movie['genre']); ?><!--">Drama</option>-->
<!--            <option value="--><?php //echo htmlspecialchars($movie['genre']); ?><!--">Horror</option>-->
<!--            <option value="--><?php //echo htmlspecialchars($movie['genre']); ?><!--">Sci-Fi</option>-->
<!--        </select>-->
<!--        <br><br>-->
        <input type="text" name="genre" value="<?php echo htmlspecialchars($movie['genre']); ?>" required><br><br>
        <label for="year">Year:</label>
        <input type="number" name="year" value="<?php echo htmlspecialchars($movie['year']); ?>" required><br><br>
        <button type="submit">Update Movie</button>
    </form>
<?php else: ?>
    <p>Movie not found.</p>
<?php endif; ?>
</body>
</html>