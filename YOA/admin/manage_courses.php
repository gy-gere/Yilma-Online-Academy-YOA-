<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

// Also check if the user is an admin
if ($_SESSION['role'] !== 'admin') {
    header("location: ../dashboard/student_dashboard.php");
    exit;
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Fetch all courses
$sql = "SELECT id, title_en, title_am, price, grade_level, subject FROM courses ORDER BY created_at DESC";
$result = $conn->query($sql);

require_once '../includes/header.php';
?>

<main>
    <div class="container py-4">
        <header class="pb-3 mb-4 border-bottom d-flex justify-content-between align-items-center">
            <a href="/" class="d-flex align-items-center text-dark text-decoration-none">
                <span class="fs-4">Manage Courses</span>
            </a>
            <a class="btn btn-primary" href="add_course.php">Add New Course</a>
        </header>

        <div class="row">
            <div class="col">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title (English)</th>
                            <th scope="col">Title (Amharic)</th>
                            <th scope="col">Price</th>
                            <th scope="col">Grade Level</th>
                            <th scope="col">Subject</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <th scope="row"><?php echo $row["id"]; ?></th>
                                    <td><?php echo htmlspecialchars($row["title_en"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["title_am"]); ?></td>
                                    <td><?php echo $row["price"]; ?></td>
                                    <td><?php echo htmlspecialchars($row["grade_level"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["subject"]); ?></td>
                                    <td>
                                        <a href="manage_lessons.php?course_id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-info">Manage Lessons</a>
                                        <a href="edit_course.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                        <form action="delete_course.php" method="post" class="d-inline">
                                            <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this course?');">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No courses found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
