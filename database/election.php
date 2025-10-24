<?php
include 'config.php'; // Include your database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'create_election') {
    // Collect form data
    $ballotType = isset($_POST['ballotType']) ? implode(", ", $_POST['ballotType']) : null;
    $candidates = isset($_POST['candidates']) ? implode(", ", $_POST['candidates']) : null;
    $electionDate = isset($_POST['date']) ? $_POST['date'] : null;
    $duration = isset($_POST['duration']) ? implode(", ", $_POST['duration']) : null;
    $createdTime = date('Y-m-d H:i:s');

    // Prepare SQL statement to insert election details into the database
    $stmt = $conn->prepare("INSERT INTO elections (ballot_type, candidates, election_date, duration, created_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $ballotType, $candidates, $electionDate, $duration, $createdTime);

    // Execute the query and check if successful
    if ($stmt->execute()) {
        echo "Election created successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
