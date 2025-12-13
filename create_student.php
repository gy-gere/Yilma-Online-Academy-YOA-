<?php
require_once 'YOA/includes/db.php';

$name = 'Student';
$email = 'student@yoa.com';
$password = password_hash('password', PASSWORD_DEFAULT);
$role = 'student';

// Check if the student already exists
$sql_check = "SELECT id FROM users WHERE email = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $email);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    echo "Student user already exists.";
} else {
    // Insert the new student user
    $sql_insert = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("ssss", $name, $email, $password, $role);

    if ($stmt_insert->execute()) {
        echo "Student user created successfully.";
    } else {
        echo "Error creating student user: " . $conn->error;
    }
    $stmt_insert->close();
}

$stmt_check->close();
$conn->close();
?>