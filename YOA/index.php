<?php
require_once 'includes/db.php';

// Fetch featured courses
$sql = "SELECT * FROM courses ORDER BY created_at DESC LIMIT 3";
$featured_courses = $conn->query($sql);

include 'includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="py-5 text-center container">
        <div class="row py-lg-5">
            <div class="col-lg-6 col-md-8 mx-auto">
                <h1 class="fw-light">Welcome to Yilma Online Academy</h1>
                <p class="lead text-muted">Your gateway to accessible, high-quality education. Explore our courses and start your learning journey today.</p>
                <p>
                    <a href="courses.php" class="btn btn-primary my-2">Browse Courses</a>
                    <a href="auth/register.php" class="btn btn-secondary my-2">Get Started</a>
                </p>
            </div>
        </div>
    </section>

    <div class="album py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Featured Courses</h2>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                <?php if ($featured_courses->num_rows > 0): ?>
                    <?php while($course = $featured_courses->fetch_assoc()): ?>
                        <div class="col">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($course['title_en']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars(substr($course['description_en'], 0, 100)); ?>...</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="btn-group">
                                            <a href="courses/view.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                        </div>
                                        <small class="text-muted"><?php echo ($course['price'] > 0) ? $course['price'] . ' ETB' : 'Free'; ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col">
                        <p>No featured courses available at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</main>

<?php
$conn->close();
include 'includes/footer.php';
?>
