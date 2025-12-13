<?php
require_once '../includes/auth.php';

// Also check if the user is an admin
if ($_SESSION['role'] !== 'admin') {
    // Redirect to student dashboard or login page if not admin
    header("location: student_dashboard.php");
    exit;
}

require_once '../includes/header.php';
?>

<main>
    <div class="container py-4">
        <header class="pb-3 mb-4 border-bottom">
            <a href="/" class="d-flex align-items-center text-dark text-decoration-none">
                <span class="fs-4">Admin Dashboard</span>
            </a>
        </header>

        <div class="p-5 mb-4 bg-light rounded-3">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold">Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</h1>
                <p class="col-md-8 fs-4">From here, you can manage all aspects of the Yilma Online Academy. Use the links below to manage courses, users, and payments.</p>
            </div>
        </div>

        <div class="row align-items-md-stretch">
            <div class="col-md-4">
                <div class="h-100 p-5 text-white bg-dark rounded-3">
                    <h2>Manage Courses</h2>
                    <p>Add, edit, or delete courses and their lessons.</p>
                    <a class="btn btn-outline-light" href="../admin/manage_courses.php" role="button">Go to Courses</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="h-100 p-5 bg-light border rounded-3">
                    <h2>Manage Users</h2>
                    <p>View and manage student and admin accounts.</p>
                    <a class="btn btn-outline-secondary" href="../admin/manage_users.php" role="button">Go to Users</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="h-100 p-5 text-white bg-primary rounded-3">
                    <h2>View Payments</h2>
                    <p>Monitor all transactions and subscription statuses.</p>
                    <a class="btn btn-outline-light" href="../admin/view_payments.php" role="button">Go to Payments</a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once '../includes/footer.php'; ?>
