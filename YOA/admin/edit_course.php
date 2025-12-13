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
if (!isset($_GET['id']) || empty(trim($_GET['id']))) {
    header("location: manage_courses.php");
    exit;
}
$course_id = trim($_GET['id']);

// Handle form submission for course update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('Invalid CSRF token');
    }

    $title_en = $_POST['title_en'];
    $title_am = $_POST['title_am'];
    $description_en = $_POST['description_en'];
    $description_am = $_POST['description_am'];
    $grade_level = $_POST['grade_level'];
    $subject = $_POST['subject'];
    $language = $_POST['language'];
    $price = $_POST['price'];

    $sql = "UPDATE courses SET title_en = ?, title_am = ?, description_en = ?, description_am = ?, grade_level = ?, subject = ?, language = ?, price = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssdi", $title_en, $title_am, $description_en, $description_am, $grade_level, $subject, $language, $price, $course_id);

    if ($stmt->execute()) {
        // Unset the token after successful submission
        unset($_SESSION['csrf_token']);
        header("location: manage_courses.php");
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
    $stmt->close();
}

// Fetch current course data to pre-fill the form
$sql = "SELECT * FROM courses WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();

if (!$course) {
    // If no course is found with the given ID, redirect
    header("location: manage_courses.php");
    exit;
}

$stmt->close();

require_once '../includes/header.php';
?>

<main>
    <div class="container py-4">
        <header class="pb-3 mb-4 border-bottom">
            <a href="manage_courses.php" class="d-flex align-items-center text-dark text-decoration-none">
                <span class="fs-4">Edit Course</span>
            </a>
        </header>

        <div class="row">
            <div class="col-md-8">
                <form action="edit_course.php?id=<?php echo $course_id; ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <div class="mb-3">
                        <label for="title_en" class="form-label">Title (English)</label>
                        <input type="text" class="form-control" id="title_en" name="title_en" value="<?php echo htmlspecialchars($course['title_en']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="title_am" class="form-label">Title (Amharic)</label>
                        <input type="text" class="form-control" id="title_am" name="title_am" value="<?php echo htmlspecialchars($course['title_am']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="description_en" class="form-label">Description (English)</label>
                        <textarea class="form-control" id="description_en" name="description_en" rows="3" required><?php echo htmlspecialchars($course['description_en']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="description_am" class="form-label">Description (Amharic)</label>
                        <textarea class="form-control" id="description_am" name="description_am" rows="3" required><?php echo htmlspecialchars($course['description_am']); ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="grade_level" class="form-label">Grade Level</label>
                                <input type="text" class="form-control" id="grade_level" name="grade_level" value="<?php echo htmlspecialchars($course['grade_level']); ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject" value="<?php echo htmlspecialchars($course['subject']); ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="language" class="form-label">Language</label>
                                <select class="form-select" id="language" name="language" required>
                                    <option value="English" <?php if ($course['language'] == 'English') echo 'selected'; ?>>English</option>
                                    <option value="Amharic" <?php if ($course['language'] == 'Amharic') echo 'selected'; ?>>Amharic</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price (ETB)</label>
                        <input type="number" class="form-control" id="price" name="price" step="0.01" value="<?php echo $course['price']; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Update Course</button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
