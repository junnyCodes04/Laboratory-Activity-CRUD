<?php
// Include the database connection file
require_once "db_connect.php";

// Define variables and initialize with empty values
$name = $email = $course = $age = "";
$name_err = $email_err = $course_err = $age_err = "";
$success_msg = "";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Validate Name
    if(empty(trim($_POST["name"]))){
        $name_err = "Please enter a name.";
    } else{
        $name = trim($_POST["name"]);
    }

    // Validate Email (and check if it already exists - Bonus point!)
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter an email.";
    } elseif(!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)){ // Form Validation Bonus
        $email_err = "Invalid email format.";
    } else{
        // Prepare a select statement to check for duplicate email
        $sql = "SELECT id FROM students WHERE email = ?";

        if($stmt = $conn->prepare($sql)){
            $stmt->bind_param("s", $param_email);
            $param_email = trim($_POST["email"]);

            if($stmt->execute()){
                $stmt->store_result();

                if($stmt->num_rows == 1){
                    $email_err = "This email is already taken.";
                } else{
                    $email = trim($_POST["email"]);
                }
            } else{
                echo "Oops! Something went wrong. Please try again later.";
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


    // Check input errors before inserting in database
    if(empty($name_err) && empty($email_err) && empty($course_err) && empty($age_err)){

        // Prepare an insert statement
        $sql = "INSERT INTO students (name, email, course, age) VALUES (?, ?, ?, ?)";

        if($stmt = $conn->prepare($sql)){
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("sssi", $param_name, $param_email, $param_course, $param_age);

            // Set parameters
            $param_name = $name;
            $param_email = $email;
            $param_course = $course;
            $param_age = $age;

            // Attempt to execute the prepared statement
            if($stmt->execute()){
                $success_msg = "Student record created successfully!";
                // Clear the form fields after successful insert (optional)
                $name = $email = $course = $age = "";
            } else{
                echo "Something went wrong. Please try again later. Error: " . $stmt->error;
            }

            // Close statement
            $stmt->close();
        }
    }

    // Close connection (optional, as it will close at the end of the script)
    // $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2>Add New Student Record</h2>
                    <a href="select.php" class="btn btn-primary">View Records</a>
                </div>
                <hr>

                <link rel="stylesheet" href="style.css">

                <?php if($success_msg): ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $success_msg; ?>
                        <a href="select.php" class="alert-link">View Records</a>
                    </div>
                <?php endif; ?>

                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    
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
                        <input type="submit" class="btn btn-primary" value="Submit">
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