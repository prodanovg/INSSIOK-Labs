<?php
include 'dbConnection.php';

$db = connectDatabase();

$filter = $_GET['genre'] ?? '';

if (!empty($filter)) {
    $stmt = $db->prepare("SELECT * FROM movies WHERE genre LIKE :filter");
    $stmt->bindValue(':filter', '%' . $filter . '%', SQLITE3_TEXT);
    $result = $stmt->execute();
} else {
    $result = $db->query("SELECT * FROM movies");
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results</title>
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
<h1>Search Results for: "<?= htmlspecialchars($filter) ?>"</h1>
<a href="index.php">← Back to all movies</a>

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
        <?php $found = false; ?>
        <?php while ($movie = $result->fetchArray(SQLITE3_ASSOC)): $found = true; ?>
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

        <?php if (!$found): ?>
            <tr><td colspan="5">No movies found.</td></tr>
        <?php endif; ?>

    <?php else: ?>
        <tr><td colspan="5">No movies found.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</body>
</html>

