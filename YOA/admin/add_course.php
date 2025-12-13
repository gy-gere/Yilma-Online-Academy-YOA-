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

    $sql = "INSERT INTO courses (title_en, title_am, description_en, description_am, grade_level, subject, language, price) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssd", $title_en, $title_am, $description_en, $description_am, $grade_level, $subject, $language, $price);

    if ($stmt->execute()) {
        // Unset the token after successful submission
        unset($_SESSION['csrf_token']);
        header("location: manage_courses.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
    $conn->close();
}

require_once '../includes/header.php';
?>

<main>
    <div class="container py-4">
        <header class="pb-3 mb-4 border-bottom">
            <a href="manage_courses.php" class="d-flex align-items-center text-dark text-decoration-none">
                <span class="fs-4">Add New Course</span>
            </a>
        </header>

        <div class="row">
            <div class="col-md-8">
                <form action="add_course.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <div class="mb-3">
                        <label for="title_en" class="form-label">Title (English)</label>
                        <input type="text" class="form-control" id="title_en" name="title_en" required>
                    </div>
                    <div class="mb-3">
                        <label for="title_am" class="form-label">Title (Amharic)</label>
                        <input type="text" class="form-control" id="title_am" name="title_am" required>
                    </div>
                    <div class="mb-3">
                        <label for="description_en" class="form-label">Description (English)</label>
                        <textarea class="form-control" id="description_en" name="description_en" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="description_am" class="form-label">Description (Amharic)</label>
                        <textarea class="form-control" id="description_am" name="description_am" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="grade_level" class="form-label">Grade Level</label>
                                <input type="text" class="form-control" id="grade_level" name="grade_level">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="language" class="form-label">Language</label>
                                <select class="form-select" id="language" name="language" required>
                                    <option value="English">English</option>
                                    <option value="Amharic">Amharic</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price (ETB)</label>
                        <input type="number" class="form-control" id="price" name="price" step="0.01" value="0.00">
                    </div>
                    <button type="submit" class="btn btn-primary">Add Course</button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php require_once '../includes/footer.php'; ?>
