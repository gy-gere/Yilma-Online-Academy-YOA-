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

// Check if course ID is provided
if (!isset($_GET['course_id']) || empty(trim($_GET['course_id']))) {
    header("location: manage_courses.php");
    exit;
}
$course_id = trim($_GET['course_id']);

// Fetch course details
$sql = "SELECT title_en FROM courses WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();
$stmt->close();

if (!$course) {
    header("location: manage_courses.php");
    exit;
}

// Fetch all lessons for the course
$sql = "SELECT id, title_en, title_am, video_url FROM lessons WHERE course_id = ? ORDER BY created_at ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$lessons = $stmt->get_result();
$stmt->close();

require_once '../includes/header.php';
?>

<main>
    <div class="container py-4">
        <header class="pb-3 mb-4 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <a href="manage_courses.php" class="btn btn-outline-secondary mb-2">Back to Courses</a>
                <h1 class="h4">Manage Lessons for: <?php echo htmlspecialchars($course['title_en']); ?></h1>
            </div>
            <a class="btn btn-primary" href="add_lesson.php?course_id=<?php echo $course_id; ?>">Add New Lesson</a>
        </header>

        <div class="row">
            <div class="col">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title (English)</th>
                            <th scope="col">Title (Amharic)</th>
                            <th scope="col">Video URL</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($lessons->num_rows > 0): ?>
                            <?php while($row = $lessons->fetch_assoc()): ?>
                                <tr>
                                    <th scope="row"><?php echo $row["id"]; ?></th>
                                    <td><?php echo htmlspecialchars($row["title_en"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["title_am"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["video_url"]); ?></td>
                                    <td>
                                        <a href="edit_lesson.php?id=<?php echo $row["id"]; ?>&course_id=<?php echo $course_id; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                        <form action="delete_lesson.php" method="post" class="d-inline">
                                            <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                                            <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this lesson?');">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">No lessons found for this course.</td>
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
