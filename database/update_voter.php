<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'update') {
    $oldVoterName = $_POST['oldVoterName'];
    $newVoterName = $_POST['newVoterName'];

    $stmt = $conn->prepare("UPDATE voterlist SET votername = ? WHERE votername = ?");
    $stmt->bind_param("ss", $newVoterName, $oldVoterName);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "<script>alert('Voter name updated successfully'); window.location.href='../admin.php';</script>";
        } else {
            echo "<script>alert('No voter found with that name'); window.location.href='../admin.php';</script>";
        }
    } else {
        echo "<script>alert('Error updating voter name: " . $stmt->error . "'); window.location.href='../admin.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
