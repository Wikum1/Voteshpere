<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'add') {
    $voterName = $_POST['voterName'];
    $voterEmail = $voterName . "@example.com"; // or get from user input
    $registerTime = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("INSERT INTO voterlist (votername, voteremail, registertime) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $voterName, $voterEmail, $registerTime);

    if ($stmt->execute()) {
        echo "Voter added successfully";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
