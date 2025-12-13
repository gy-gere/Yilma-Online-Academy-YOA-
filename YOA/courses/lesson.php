<?php
require_once '../includes/auth.php'; // Ensures the user is logged in
require_once '../includes/db.php';

// Check if lesson ID is provided
if (!isset($_GET['id']) || empty(trim($_GET['id']))) {
    header("location: ../dashboard/student_dashboard.php");
    exit;
}
$lesson_id = trim($_GET['id']);
$user_id = $_SESSION['id'];

// Fetch lesson details and course ID
$sql = "SELECT l.*, c.id as course_id FROM lessons l JOIN courses c ON l.course_id = c.id WHERE l.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $lesson_id);
$stmt->execute();
$result = $stmt->get_result();
$lesson = $result->fetch_assoc();
$stmt->close();

if (!$lesson) {
    header("location: ../dashboard/student_dashboard.php");
    exit;
}
$course_id = $lesson['course_id'];

// Verify that the user is enrolled in this course
$sql = "SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $course_id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows == 0) {
    // If not enrolled, redirect
    header("location: ../courses/view.php?id=" . $course_id . "&error=not_enrolled");
    exit;
}
$stmt->close();

require_once '../includes/header.php';
?>

<main>
    <div class="container py-4">
        <header class="pb-3 mb-4 border-bottom">
            <h1 class="h4"><?php echo htmlspecialchars($lesson['title_en']); ?></h1>
            <a href="view.php?id=<?php echo $course_id; ?>" class="btn btn-sm btn-outline-secondary">Back to Course</a>
        </header>

        <div class="row">
            <div class="col-md-8">
                <!-- Video Player -->
                <div class="mb-4">
                    <?php if (!empty($lesson['video_url'])): ?>
                        <div class="ratio ratio-16x9">
                            <iframe src="<?php echo htmlspecialchars($lesson['video_url']); ?>" title="Lesson Video" allowfullscreen></iframe>
                        </div>
                    <?php else: ?>
                        <p>No video available for this lesson.</p>
                    <?php endif; ?>
                </div>

                <!-- Resources -->
                <?php if (!empty($lesson['pdf_resource'])): ?>
                    <a href="<?php echo htmlspecialchars($lesson['pdf_resource']); ?>" class="btn btn-primary" target="_blank">Download PDF Resource</a>
                <?php endif; ?>
            </div>
            <div class="col-md-4">
                <!-- Progress Tracking -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Progress</h5>
                        <p>Click the button below to mark this lesson as complete.</p>
                        <button class="btn btn-success w-100">Mark as Complete</button>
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
