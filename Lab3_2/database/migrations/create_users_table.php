<?php

include "./database/db_connection.php";
//include "../db_connection.php";

$db = connectDatabase();

$query = "CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(30) NOT NULL,
    password VARCHAR(30) NOT NULL
    );";

$db->exec($query);

?>