<?php

include "../database/db_connection.php";

session_start();
require '../jwt_helper.php';

if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    header("Location: ../pages/auth/login.php");
    exit;
}



if($_SERVER["REQUEST_METHOD"] === "POST"){
    $db = connectDatabase();

    $name = $_POST["name"] ?? '';
    $type = $_POST["type"] ?? '';
    $location = $_POST["location"] ?? '';
    $date = $_POST["date"] ?? '';

    $stmt = $db->prepare("INSERT INTO events (name, type, location, date) VALUES (:name, :type, :location, :date)");
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':type', $type);
    $stmt->bindValue(':location', $location);
    $stmt->bindValue(':date', $date);

    if($stmt->execute()){
        header("Location: ../index.php");
    }
    else{
        echo "error" . $db->errorInfo();
    }
    $db=null;
}
else {
    echo "no post made";
}
?>