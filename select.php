<?php
// Include the database connection file
require_once "db_connect.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Student Records (CRUD)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Student Records</h2>
            <a href="insert.php" class="btn btn-primary">
                + Add New Student
            </a>
        </div>
        <hr>

        <?php
        // Attempt select query execution
        $sql = "SELECT * FROM students ORDER BY name ASC"; // Sorting by name (Bonus point)

        if($result = $conn->query($sql)){
            if($result->num_rows > 0){
                echo '<div class="table-responsive">';
                echo '<table class="table table-bordered table-hover" style="background:rgba(255,255,255,0.98);border-radius:12px;">'; // Bootstrap Table Style
                    echo '<thead>';
                        echo '<tr>';
                            echo '<th>#ID</th>';
                            echo '<th>Name</th>';
                            echo '<th>Email</th>';
                            echo '<th>Course</th>';
                            echo '<th>Age</th>';
                            echo '<th>Actions</th>';
                        echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';
                    while($row = $result->fetch_assoc()){
                        echo '<tr>';
                            echo '<td>' . $row['id'] . '</td>';
                            echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['course']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['age']) . '</td>';
                            echo '<td>';
                                // Edit Link
                                echo '<a href="update.php?id=' . $row['id'] . '" class="btn btn-sm btn-primary me-2">Edit</a>';
                                // Delete Link (Triggering a Bootstrap Modal Confirmation - Bonus point)
                                echo '<button type="button" class="btn btn-sm btn-danger delete-btn" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-id="' . $row['id'] . '">Delete</button>';
                            echo '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody>';
                echo '</table>';
                echo '</div>';
                
                // Free result set
                $result->free();
            } else{
                echo '<div class="alert alert-warning">No records were found.</div>';
            }
        } else{
            echo "ERROR: Could not execute $sql. " . $conn->error;
        }

        // Close connection
        $conn->close();
        ?>
    </div>

        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius:14px;">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Deletion</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete this record? This action cannot be undone.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <a id="deleteRecordLink" href="#" class="btn btn-danger">Delete</a>
                    </div>
                </div>
            </div>
        </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // When the delete button is clicked, update the modal's delete link URL
        document.addEventListener('DOMContentLoaded', function() {
            var confirmDeleteModal = document.getElementById('confirmDeleteModal');
            confirmDeleteModal.addEventListener('show.bs.modal', function (event) {
                // Button that triggered the modal
                var button = event.relatedTarget;
                // Extract info from data-bs-* attributes
                var recordId = button.getAttribute('data-id');
                // Update the modal's delete link href attribute
                var deleteLink = document.getElementById('deleteRecordLink');
                deleteLink.href = 'delete.php?id=' + recordId;
            });
        });
    </script>
</body>
</html>