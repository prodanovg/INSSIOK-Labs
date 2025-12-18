<?php

include "../database/db_connection.php";
session_start();
require '../jwt_helper.php';

if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    header("Location: ../pages/auth/login.php");
    exit;
}

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $db = connectDatabase();

    $stmt = $db->prepare("SELECT * FROM events WHERE id = :id");
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    $db=null;

}
else{
    echo "invalid id";
}
?>

<?php if($event): ?>
<form action="/handlers/update_handler.php" method="post">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($event['id']); ?>">
    <label for="name">Event name</label>
    <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($event["name"]) ?>" required>
    <br/>
    <label for="location">Location</label>
    <input type="text" name="location" id="location"  value="<?php echo htmlspecialchars($event["location"]) ?>" required>
    <br/>
    <label for="date">Date</label>
    <input type="date" name="date" id="date"  value="<?php echo htmlspecialchars($event["date"]) ?>" required>
    <br/>
    <label for="type">Type</label>
    <select name="type">
        <option <?php echo htmlspecialchars($event["type"]) === 'public' ? 'selected=true' : ''; ?> value="public">Public</option>
        <option <?php echo htmlspecialchars($event["type"]) === 'private' ? 'selected=true' : ''; ?> value="private">Private</option>

    </select>
    <br/>
    <button type="submit">Update event</button>
</form>
<?php else: ?>

<p>Expense not found</p>
<?php endif; ?>