<?php
require_once '../includes/auth.php'; // Ensures the user is logged in
require_once '../includes/db.php';

// Check if course ID is provided
if (!isset($_GET['course_id']) || empty(trim($_GET['course_id']))) {
    header("location: category.php");
    exit;
}
$course_id = trim($_GET['course_id']);
$user_id = $_SESSION['id'];

// Check if the user is already enrolled
$sql = "SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $course_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // User is already enrolled, redirect to dashboard or course page
    header("location: ../dashboard/student_dashboard.php?message=already_enrolled");
    exit;
}
$stmt->close();

// Enroll the user in the course
$sql = "INSERT INTO enrollments (user_id, course_id, status) VALUES (?, ?, 'active')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $course_id);

if ($stmt->execute()) {
    // Enrollment successful
    header("location: ../dashboard/student_dashboard.php?message=enrollment_success");
} else {
    // Handle error
    echo "Error: Could not enroll in the course.";
}

$stmt->close();
$conn->close();
?>
