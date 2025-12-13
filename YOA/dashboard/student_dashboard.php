<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
?>

<main>
    <div class="container py-4">
        <header class="pb-3 mb-4 border-bottom">
            <a href="/" class="d-flex align-items-center text-dark text-decoration-none">
                <span class="fs-4">Student Dashboard</span>
            </a>
        </header>

        <div class="p-5 mb-4 bg-light rounded-3">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold">Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</h1>
                <p class="col-md-8 fs-4">This is your personal dashboard. Here you can track your progress, access your courses, and view your certificates.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <h2>My Courses</h2>
                <p>A list of your enrolled courses will be displayed here.</p>
                <!-- Placeholder for enrolled courses -->
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Progress</h5>
                        <p class="card-text">Your overall progress will be shown here.</p>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 25%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%</div>
                        </div>
                    </div>
                </div>
                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">Certificates</h5>
                        <p class="card-text">Links to your earned certificates will be available here.</p>
                        <a href="#" class="btn btn-primary">View Certificates</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col">
                <h2>Recommended Courses</h2>
                <p>New courses recommended for you will appear here.</p>
                <!-- Placeholder for recommended courses -->
            </div>
        </div>
    </div>
</main>

<?php require_once '../includes/footer.php'; ?>
