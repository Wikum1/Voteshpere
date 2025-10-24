<?php
    require 'config.php'; //Link the database connection

    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        //SQl query delete the message
        $sql = "DELETE FROM message WHERE id=$id";
        
        //Excute the query
        if ($conn->query($sql) === TRUE) {
            echo 'success'; //Return success if the record disabled.
        } else {
            echo 'error'; //Return error if the deletation fail.
        
        }
    } else {
        echo 'invalid'; //Return invalid if not set.
        
    }

    $conn->close();
?>
