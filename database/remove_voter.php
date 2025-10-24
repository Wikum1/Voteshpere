<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'remove') {
    $voterName = $_POST['voterName'];

    $stmt = $conn->prepare("DELETE FROM voterlist WHERE votername = ?");
    $stmt->bind_param("s", $voterName);

    if ($stmt->execute()) {
        echo "Voter removed successfully";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
