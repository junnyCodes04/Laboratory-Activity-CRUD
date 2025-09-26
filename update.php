<?php
// Include the database connection file
require_once "db_connect.php";

// Define variables and initialize with empty values
$id = $name = $email = $course = $age = "";
$name_err = $email_err = $course_err = $age_err = "";
$success_msg = "";

// Processing form data when form is submitted
if(isset($_POST["id"]) && !empty($_POST["id"])){
    // Get hidden input value
    $id = $_POST["id"];

    // ... [ Form Validation and Sanitization Logic (Same as in insert.php, but need to handle unique email check carefully) ] ...
    
    // Validate Name
    if(empty(trim($_POST["name"]))){
        $name_err = "Please enter a name.";
    } else{
        $name = trim($_POST["name"]);
    }

    // Validate Email
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter an email.";
    } elseif(!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)){ 
        $email_err = "Invalid email format.";
    } else{
        // For update, check if email is taken by *another* student
        $sql = "SELECT id FROM students WHERE email = ? AND id != ?";

        if($stmt = $conn->prepare($sql)){
            $stmt->bind_param("si", $param_email, $param_id);
            $param_email = trim($_POST["email"]);
            $param_id = $id;

            if($stmt->execute()){
                $stmt->store_result();
                if($stmt->num_rows >= 1){
                    $email_err = "This email is already taken by another user.";
                } else{
                    $email = trim($_POST["email"]);
                }
            }
            $stmt->close();
        }
    }

    // Validate Course
    if(empty(trim($_POST["course"]))){
        $course_err = "Please enter a course.";
    } else{
        $course = trim($_POST["course"]);
    }

    // Validate Age
    if(empty(trim($_POST["age"]))){
        $age_err = "Please enter an age.";
    } elseif(!ctype_digit(trim($_POST["age"])) || intval(trim($_POST["age"])) < 16){
        $age_err = "Age must be a positive integer (e.g., 16+).";
    } else{
        $age = intval(trim($_POST["age"]));
    }


    // Check input errors before updating the database
    if(empty($name_err) && empty($email_err) && empty($course_err) && empty($age_err)){
        // Fetch current data from database to compare
        $sql_check = "SELECT name, email, course, age FROM students WHERE id = ?";
        if($stmt_check = $conn->prepare($sql_check)){
            $stmt_check->bind_param("i", $param_id_check);
            $param_id_check = $id;
            if($stmt_check->execute()){
                $result_check = $stmt_check->get_result();
                if($result_check->num_rows == 1){
                    $row_check = $result_check->fetch_assoc();
                    $changed = false;
                    if($row_check['name'] !== $name) $changed = true;
                    if($row_check['email'] !== $email) $changed = true;
                    if($row_check['course'] !== $course) $changed = true;
                    if((int)$row_check['age'] !== (int)$age) $changed = true;
                    if($changed){
                        // Prepare an update statement
                        $sql = "UPDATE students SET name=?, email=?, course=?, age=? WHERE id=?";
                        if($stmt = $conn->prepare($sql)){
                            $stmt->bind_param("sssii", $param_name, $param_email, $param_course, $param_age, $param_id);
                            $param_name = $name;
                            $param_email = $email;
                            $param_course = $course;
                            $param_age = $age;
                            $param_id = $id;
                            if($stmt->execute()){
                                header("Location: select.php");
                                exit();
                            } else{
                                echo "Something went wrong. Please try again later. Error: " . $stmt->error;
                            }
                            $stmt->close();
                        }
                    } else {
                        $success_msg = "No changes detected. Record was not updated.";
                    }
                }
            }
            $stmt_check->close();
        }
    }
} else {
    // Check if ID parameter exists (for fetching initial data)
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        // Get URL parameter
        $id = trim($_GET["id"]);

        // Prepare a select statement
        $sql = "SELECT * FROM students WHERE id = ?";
        if($stmt = $conn->prepare($sql)){
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("i", $param_id);

            // Set parameters
            $param_id = $id;

            // Attempt to execute the prepared statement
            if($stmt->execute()){
                $result = $stmt->get_result();

                if($result->num_rows == 1){
                    // Fetch result row as an associative array
                    $row = $result->fetch_assoc();
                    
                    // Retrieve individual field value
                    $name = $row["name"];
                    $email = $row["email"];
                    $course = $row["course"];
                    $age = $row["age"];
                } else{
                    // URL doesn't contain valid id parameter. Redirect to error page or index.
                    header("location: select.php");
                    exit();
                }
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }
            // Close statement
            $stmt->close();
        }
    } else{
        // URL doesn't contain id parameter. Redirect to error page or index.
        header("location: select.php");
        exit();
    }
}

// Close connection (optional, as it will close at the end of the script)
// $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Student Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <h2>Update Student Record</h2>
                <hr>

                <?php if($success_msg): ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $success_msg; ?>
                    </div>
                <?php endif; ?>

                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" id="name" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($name); ?>">
                        <div class="invalid-feedback">
                            <?php echo $name_err; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($email); ?>">
                        <div class="invalid-feedback">
                            <?php echo $email_err; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="course" class="form-label">Course</label>
                        <input type="text" name="course" id="course" class="form-control <?php echo (!empty($course_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($course); ?>">
                        <div class="invalid-feedback">
                            <?php echo $course_err; ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="age" class="form-label">Age</label>
                        <input type="number" name="age" id="age" class="form-control <?php echo (!empty($age_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($age); ?>">
                        <div class="invalid-feedback">
                            <?php echo $age_err; ?>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <input type="submit" class="btn btn-primary" value="Update Record">
                        <a href="select.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
// Close connection if it's still open (good practice)
if(isset($conn)) {
    $conn->close();
}
?>