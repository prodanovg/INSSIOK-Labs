<?php

include "./database/db_connection.php";
session_start();
require './jwt_helper.php';

if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    header("Location: ../pages/auth/login.php");
    exit;
}
$db = connectDatabase();

$query = "SELECT * FROM events";
$result = $db->query($query);

if(!$result) {
    echo "Error msg";
}

?>

<body>
<h1>
    Events
</h1>
<a href="pages/create.php">Add Event</a>
<a href="handlers/auth/logout.php">Logout</a>
<table>
    <thead>
    <tr>
        <td>ID</td>
        <td>Event name</td>
        <td>Location</td>
        <td>Date</td>
        <td>Type</td>
        <td>Actions</td>
    </tr>
    </thead>
    <tbody>
    <?php if($result): ?>
        <?php while($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?php echo htmlspecialchars($row["id"])?></td>
            <td><?php echo htmlspecialchars($row["name"])?></td>
            <td><?php echo htmlspecialchars($row["location"])?></td>
            <td><?php echo htmlspecialchars($row["date"])?></td>
            <td><?php echo htmlspecialchars($row["type"])?></td>
            <td>
                <form action="handlers/delete_handler.php" method="post" style="display: inline">
                    <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                    <button type="submit">Delete</button>
                </form>
                <form action="pages/update.php" method="get" style="display: inline">
                    <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="6">Empty message</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

</body>

