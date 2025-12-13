<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

// Also check if the user is an admin
if ($_SESSION['role'] !== 'admin') {
    header("location: ../dashboard/student_dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('Invalid CSRF token');
    }

    if(isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['course_id']) && !empty($_POST['course_id'])){
        $lesson_id = $_POST['id'];
        $course_id = $_POST['course_id'];

        // Prepare a delete statement
        $sql = "DELETE FROM lessons WHERE id = ?";

        if($stmt = $conn->prepare($sql)){
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("i", $param_id);

            // Set parameters
            $param_id = $lesson_id;

            // Attempt to execute the prepared statement
            if($stmt->execute()){
                // Records deleted successfully. Redirect to landing page
                // Unset the token after successful submission
                unset($_SESSION['csrf_token']);
                header("location: manage_lessons.php?course_id=" . $course_id);
                exit();
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }
        }

        // Close statement
        $stmt->close();

        // Close connection
        $conn->close();
    } else {
        // If id is not set, redirect to manage courses
        header("location: manage_courses.php");
        exit();
    }
} else {
    // If the request is not a POST, redirect
    header("location: manage_courses.php");
    exit();
}
?>