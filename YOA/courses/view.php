<?php
require_once '../includes/db.php';
session_start();

// Check if course ID is provided
if (!isset($_GET['id']) || empty(trim($_GET['id']))) {
    header("location: category.php");
    exit;
}
$course_id = trim($_GET['id']);

// Fetch course details
$sql = "SELECT * FROM courses WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();
$stmt->close();

if (!$course) {
    header("location: category.php");
    exit;
}

// Fetch lessons for the course
$sql = "SELECT id, title_en, title_am FROM lessons WHERE course_id = ? ORDER BY created_at ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$lessons = $stmt->get_result();
$stmt->close();

// Check if the user is enrolled
$is_enrolled = false;
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    $user_id = $_SESSION['id'];
    $sql = "SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $course_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $is_enrolled = true;
    }
    $stmt->close();
}

require_once '../includes/header.php';
?>

<main>
    <div class="container py-4">
        <div class="row">
            <div class="col-md-8">
                <header class="pb-3 mb-4 border-bottom">
                    <h1 class="h4"><?php echo htmlspecialchars($course['title_en']); ?></h1>
                    <h2 class="h5 text-muted"><?php echo htmlspecialchars($course['title_am']); ?></h2>
                </header>

                <div class="mb-4">
                    <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($course['description_en'])); ?></p>
                </div>

                <h3>Lessons</h3>
                <ul class="list-group">
                    <?php if ($lessons->num_rows > 0): ?>
                        <?php while($lesson = $lessons->fetch_assoc()): ?>
                            <li class="list-group-item">
                                <?php if ($is_enrolled): ?>
                                    <a href="lesson.php?id=<?php echo $lesson['id']; ?>"><?php echo htmlspecialchars($lesson['title_en']); ?></a>
                                <?php else: ?>
                                    <?php echo htmlspecialchars($lesson['title_en']); ?>
                                <?php endif; ?>
                                (<?php echo htmlspecialchars($lesson['title_am']); ?>)
                            </li>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <li class="list-group-item">No lessons available for this course yet.</li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Course Details</h5>
                        <p><strong>Grade Level:</strong> <?php echo htmlspecialchars($course['grade_level']); ?></p>
                        <p><strong>Subject:</strong> <?php echo htmlspecialchars($course['subject']); ?></p>
                        <p><strong>Language:</strong> <?php echo htmlspecialchars($course['language']); ?></p>
                        <p><strong>Price:</strong> <?php echo ($course['price'] > 0) ? $course['price'] . ' ETB' : 'Free'; ?></p>

                        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                            <?php if ($is_enrolled): ?>
                                <a href="../dashboard/student_dashboard.php" class="btn btn-success w-100">Go to Dashboard</a>
                            <?php else: ?>
                                <a href="enroll.php?course_id=<?php echo $course['id']; ?>" class="btn btn-primary w-100">Enroll Now</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="../auth/login.php" class="btn btn-primary w-100">Login to Enroll</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
