<?php
// Include the database connection file
require_once "db_connect.php";

// Check if id parameter is set
if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
    // Prepare a delete statement
    $sql = "DELETE FROM students WHERE id = ?";

    if($stmt = $conn->prepare($sql)){
        // Bind variables to the prepared statement as parameters
        $stmt->bind_param("i", $param_id);

        // Set parameters
        $param_id = trim($_GET["id"]);

        // Attempt to execute the prepared statement
        if($stmt->execute()){
            // Records deleted successfully. Redirect to select page
            header("location: select.php");
            exit();
        } else{
            echo "Oops! Something went wrong. Please try again later. Error: " . $stmt->error;
        }

        // Close statement
        $stmt->close();
    }
    
    // Close connection
    $conn->close();
} else{
    // If id is not set, redirect to select page
    header("location: select.php");
    exit();
}
?>