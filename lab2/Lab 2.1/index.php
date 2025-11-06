<?php
include 'dbConnection.php';

$db = connectDatabase();

$result = $db->query("SELECT * FROM movies");

if (!$result) {
    die("Error fetching movies: " . $db->lastErrorMsg());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Movies</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
            text-align: left;
        }
    </style>
</head>
<body>
<div style="display: flex; align-items: center; justify-content: space-between">
    <h1>Movies List</h1>
    <a href="add_movie_form.php">Add new movie</a>
    <br>
    <form action="search.php" method="get" style="display:inline;">
        <label for="search">Search:</label>
        <input type="text" name="search" id="search" required>
        <button type="submit">Search</button>
    </form>
    <form action="filter.php" method="get" style="display:inline;">
        <label for="genre">Genre:</label>
        <select name="genre" id="genre">
            <option value="">All genres</option>
            <option value="Action">Action</option>
            <option value="Comedy">Comedy</option>
            <option value="Drama">Drama</option>
            <option value="Horror">Horror</option>
            <option value="Sci-Fi">Sci-Fi</option>
        </select>
        <button type="submit">Filter</button>
    </form>
</div>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Genre</th>
        <th>Year</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php if ($result): ?>
        <?php while ($movie = $result->fetchArray(SQLITE3_ASSOC)): ?>
            <tr>
                <td><?= htmlspecialchars($movie['id']) ?></td>
                <td><?= htmlspecialchars($movie['title']) ?></td>
                <td><?= htmlspecialchars($movie['genre']) ?></td>
                <td><?= htmlspecialchars($movie['year']) ?></td>
                <td>
                    <form action="delete_movie.php" method="post" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $movie['id'] ?>">
                        <button type="submit">Delete</button>
                    </form>
                    <form action="update_movie_form.php" method="get" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $movie['id'] ?>">
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="5">No movies found.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</body>
</html>
