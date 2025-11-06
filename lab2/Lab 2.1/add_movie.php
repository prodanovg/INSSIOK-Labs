<?php
include 'dbConnection.php';

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $title = $_POST['title'] ?? '';
    $genre = $_POST['genre'] ?? '';
    $year = (int)$_POST['year'] ?? '';

    if(empty($title) || empty($genre) || $year <= 0){
        echo "Please fill all the fields in the form.";
        exit;
    }

    $db = connectDatabase();
    $stmt = $db->prepare("INSERT INTO movies (title,genre,year) VALUES(:title,:genre,:year)");
    $stmt->bindValue(':title', $title, SQLITE3_TEXT);
    $stmt->bindValue(':genre', $genre, SQLITE3_TEXT);
    $stmt->bindValue(':year', $year, SQLITE3_INTEGER);


    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error adding movies: " . $db->lastErrorMsg();
    }

    $db->close();
} else {
    echo "Invalid request method. Please submit the form to add a movie.";

}


