<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add movie</title>
</head>
<body>
<form action="add_movie.php" method="POST">
    <label for="title">Title:</label>
    <input type="text" name="title" id="title" required>
    <br />
    <label for="genre">Genre:</label>
    <select name="genre" id="genre">
        <option value="">All genres</option>
        <option value="Action">Action</option>
        <option value="Comedy">Comedy</option>
        <option value="Drama">Drama</option>
        <option value="Horror">Horror</option>
        <option value="Sci-Fi">Sci-Fi</option>
    </select>
    <br />
    <label for="year">Year:</label>
    <input type="number" name="year" id="year" required>
    <br />
    <button type="submit">Add Movie</button>
</form>
</body>