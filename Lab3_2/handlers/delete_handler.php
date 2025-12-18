<?php

session_start();
require '../jwt_helper.php';

if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    header("Location: ../pages/auth/login.php");
    exit;
}
include "../database/db_connection.php";

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])){
    $id = intval($_POST["id"]);

    $db = connectDatabase();

    $check = $db->prepare("SELECT type FROM events WHERE id = :id");
    $check->bindValue(':id', $id, PDO::PARAM_INT);
    $check->execute();

    $type = $check->fetch(PDO::FETCH_ASSOC);

    if ($type['type'] === "Private" || $type['type'] === "private") {
        echo "You cant delete private event";
        sleep(1);
        header("Location: ../index.php");
        exit();
    }

    $stmt = $db->prepare("DELETE FROM events WHERE id = :id");
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    header("Location: ../index.php");
    $db=null;
    exit();

}
else{
    echo "no post deleted";
}

?>