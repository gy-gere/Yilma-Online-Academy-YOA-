<?php
require_once '../includes/db.php';

// Initialize filter variables
$search = $_GET['search'] ?? '';
$grade_level = $_GET['grade_level'] ?? '';
$subject = $_GET['subject'] ?? '';
$language = $_GET['language'] ?? '';

// Build the base query
$sql = "SELECT * FROM courses WHERE 1=1";
$params = [];
$types = '';

// Add search term to the query
if (!empty($search)) {
    $sql .= " AND (title_en LIKE ? OR description_en LIKE ?)";
    $searchTerm = "%{$search}%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= 'ss';
}

// Add filters to the query
if (!empty($grade_level)) {
    $sql .= " AND grade_level = ?";
    $params[] = $grade_level;
    $types .= 's';
}
if (!empty($subject)) {
    $sql .= " AND subject = ?";
    $params[] = $subject;
    $types .= 's';
}
if (!empty($language)) {
    $sql .= " AND language = ?";
    $params[] = $language;
    $types .= 's';
}

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$courses = $stmt->get_result();

require_once '../includes/header.php';
?>

<main>
    <div class="container py-4">
        <header class="pb-3 mb-4 border-bottom">
            <h1 class="h4">Course Catalog</h1>
        </header>

        <!-- Filter and Search Form -->
        <form action="category.php" method="get" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search courses..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-2">
                <select name="grade_level" class="form-select">
                    <option value="">All Grades</option>
                    <!-- TODO: Populate with dynamic values -->
                    <option value="Grade 9" <?php if ($grade_level == 'Grade 9') echo 'selected'; ?>>Grade 9</option>
                    <option value="Grade 10" <?php if ($grade_level == 'Grade 10') echo 'selected'; ?>>Grade 10</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="subject" class="form-select">
                    <option value="">All Subjects</option>
                    <!-- TODO: Populate with dynamic values -->
                    <option value="Physics" <?php if ($subject == 'Physics') echo 'selected'; ?>>Physics</option>
                    <option value="Mathematics" <?php if ($subject == 'Mathematics') echo 'selected'; ?>>Mathematics</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="language" class="form-select">
                    <option value="">All Languages</option>
                    <option value="English" <?php if ($language == 'English') echo 'selected'; ?>>English</option>
                    <option value="Amharic" <?php if ($language == 'Amharic') echo 'selected'; ?>>Amharic</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
            <?php if ($courses->num_rows > 0): ?>
                <?php while($course = $courses->fetch_assoc()): ?>
                    <div class="col">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($course['title_en']); ?> (<?php echo htmlspecialchars($course['title_am']); ?>)</h5>
                                <p class="card-text"><?php echo htmlspecialchars(substr($course['description_en'], 0, 100)); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <a href="view.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                    </div>
                                    <small class="text-muted"><?php echo ($course['price'] > 0) ? $course['price'] . ' ETB' : 'Free'; ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col">
                    <p>No courses found matching your criteria.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
$stmt->close();
$conn->close();
require_once '../includes/footer.php';
?>