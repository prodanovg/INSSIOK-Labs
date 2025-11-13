<?php
include '../database/db_connection.php';
session_start();
require '../jwt_helper.php';

if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    header("Location: ../pages/auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $db = connectDatabase();

    $checkstmt = $db->prepare("SELECT date FROM cameras WHERE id = :id");
    $checkstmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $checkstmt->execute();
    $row = $checkstmt->fetch(PDO::FETCH_ASSOC);


    if ($row && isset($row['date'])) {
        $dbDate = new DateTime($row['date']);
        $dateNow = new DateTime();
        $dateDiff = $dateNow->diff($dbDate);
        if ($dateDiff->days > 7 && $dbDate < $dateNow) {
            echo "<script>alert('Ne moze da se izbrise');
                  window.location.href='../index.php';</script>";
            exit;
        } else {
            $stmt = $db->prepare("DELETE FROM cameras WHERE id = :id");
            $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
            $stmt->execute();
        }
    }

    $db = null;

    header("Location: ../index.php");
    exit();
} else {
    echo "Invalid request.";
}
?>