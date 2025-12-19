<?php include 'includes/header.php'; ?>

<main>
    <!-- Hero Section -->
    <section class="py-5 text-center container">
        <div class="row py-lg-5">
            <div class="col-lg-6 col-md-8 mx-auto">
                <h1 class="fw-light">Welcome to Yilma Online Academy</h1>
                <p class="lead text-muted">Your gateway to accessible, high-quality education. Explore our courses and start your learning journey today.</p>
                <p>
                    <a href="courses/category.php" class="btn btn-primary my-2">Browse Courses</a>
                    <a href="auth/register.php" class="btn btn-secondary my-2">Get Started</a>
                </p>
            </div>
        </div>
    </section>

    <div class="album py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Featured Courses</h2>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                <?php
                include 'includes/db.php';
                $sql = "SELECT * FROM courses ORDER BY created_at DESC LIMIT 6";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<div class="col">';
                        echo '    <div class="card shadow-sm">';
                        echo '        <svg class="bd-placeholder-img card-img-top" width="100%" height="225" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#55595c"></rect><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>';
                        echo '        <div class="card-body">';
                        echo '            <h5 class="card-title">' . htmlspecialchars($row["title_en"]) . '</h5>';
                        echo '            <p class="card-text">' . htmlspecialchars(substr($row["description_en"], 0, 100)) . '...</p>';
                        echo '            <div class="d-flex justify-content-between align-items-center">';
                        echo '                <div class="btn-group">';
                        echo '                    <a href="courses/course_details.php?id=' . $row["id"] . '" class="btn btn-sm btn-outline-secondary">View</a>';
                        echo '                </div>';
                        echo '                <small class="text-muted">' . ($row["price"] > 0 ? htmlspecialchars($row["price"]) . ' ETB' : 'Free') . '</small>';
                        echo '            </div>';
                        echo '        </div>';
                        echo '    </div>';
                        echo '</div>';
                    }
                } else {
                    echo "<p>No courses found.</p>";
                }
                $conn->close();
                ?>
            </div>
        </div>
    </div>

</main>

<?php include 'includes/footer.php'; ?>
