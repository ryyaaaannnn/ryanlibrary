<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $penalty = $_POST['penalty'];
    $days = $_POST['days'];

    $sql = "UPDATE settings SET penalty_rate = '$penalty', allowable_days = '$days' WHERE id = 1";

    if ($conn->query($sql)) {
        header("Location: settings.php?status=success");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>