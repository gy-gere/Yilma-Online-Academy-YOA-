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

// Check if lesson ID and course ID are provided
if (!isset($_GET['id']) || empty(trim($_GET['id'])) || !isset($_GET['course_id']) || empty(trim($_GET['course_id']))) {
    header("location: manage_courses.php");
    exit;
}
$lesson_id = trim($_GET['id']);
$course_id = trim($_GET['course_id']);

// Handle form submission for lesson update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('Invalid CSRF token');
    }

    $title_en = $_POST['title_en'];
    $title_am = $_POST['title_am'];
    $video_url = $_POST['video_url'];
    $pdf_resource = $_POST['pdf_resource'];

    $sql = "UPDATE lessons SET title_en = ?, title_am = ?, video_url = ?, pdf_resource = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $title_en, $title_am, $video_url, $pdf_resource, $lesson_id);

    if ($stmt->execute()) {
        // Unset the token after successful submission
        unset($_SESSION['csrf_token']);
        header("location: manage_lessons.php?course_id=" . $course_id);
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
    $stmt->close();
}

// Fetch current lesson data to pre-fill the form
$sql = "SELECT * FROM lessons WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $lesson_id);
$stmt->execute();
$result = $stmt->get_result();
$lesson = $result->fetch_assoc();
$stmt->close();

if (!$lesson) {
    header("location: manage_lessons.php?course_id=" . $course_id);
    exit;
}

require_once '../includes/header.php';
?>

<main>
    <div class="container py-4">
        <header class="pb-3 mb-4 border-bottom">
            <a href="manage_lessons.php?course_id=<?php echo $course_id; ?>" class="d-flex align-items-center text-dark text-decoration-none">
                <span class="fs-4">Edit Lesson</span>
            </a>
        </header>

        <div class="row">
            <div class="col-md-8">
                <form action="edit_lesson.php?id=<?php echo $lesson_id; ?>&course_id=<?php echo $course_id; ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <div class="mb-3">
                        <label for="title_en" class="form-label">Title (English)</label>
                        <input type="text" class="form-control" id="title_en" name="title_en" value="<?php echo htmlspecialchars($lesson['title_en']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="title_am" class="form-label">Title (Amharic)</label>
                        <input type="text" class="form-control" id="title_am" name="title_am" value="<?php echo htmlspecialchars($lesson['title_am']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="video_url" class="form-label">Video URL</label>
                        <input type="text" class="form-control" id="video_url" name="video_url" value="<?php echo htmlspecialchars($lesson['video_url']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="pdf_resource" class="form-label">PDF Resource</label>
                        <input type="text" class="form-control" id="pdf_resource" name="pdf_resource" value="<?php echo htmlspecialchars($lesson['pdf_resource']); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Update Lesson</button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
