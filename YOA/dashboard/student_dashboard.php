<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$user_id = $_SESSION['id'];

// Fetch enrolled courses
$sql = "SELECT c.id, c.title_en, c.description_en FROM courses c INNER JOIN enrollments e ON c.id = e.course_id WHERE e.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$enrolled_courses = $stmt->get_result();
$stmt->close();

require_once '../includes/header.php';
?>

<main>
    <div class="container py-4">
        <header class="pb-3 mb-4 border-bottom">
            <h1 class="h4">Student Dashboard</h1>
        </header>

        <div class="p-5 mb-4 bg-light rounded-3">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold">Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</h1>
                <p class="col-md-8 fs-4">This is your personal dashboard. Here you can track your progress, access your courses, and view your certificates.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <h2>My Courses</h2>
                <?php if ($enrolled_courses->num_rows > 0): ?>
                    <div class="list-group">
                        <?php while($course = $enrolled_courses->fetch_assoc()): ?>
                            <a href="../courses/view.php?id=<?php echo $course['id']; ?>" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1"><?php echo htmlspecialchars($course['title_en']); ?></h5>
                                </div>
                                <p class="mb-1"><?php echo htmlspecialchars(substr($course['description_en'], 0, 150)); ?>...</p>
                            </a>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p>You are not enrolled in any courses yet. <a href="../courses/category.php">Browse our courses</a> to get started.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
