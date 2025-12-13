<?php
require_once '../includes/auth.php';

// Also check if the user is an admin
if ($_SESSION['role'] !== 'admin') {
    header("location: ../dashboard/student_dashboard.php");
    exit;
}

require_once '../includes/header.php';
?>

<main>
    <div class="container py-4">
        <header class="pb-3 mb-4 border-bottom">
            <a href="/" class="d-flex align-items-center text-dark text-decoration-none">
                <span class="fs-4">View Payments</span>
            </a>
        </header>

        <div class="p-5 mb-4 bg-light rounded-3">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold">Payment Management</h1>
                <p class="col-md-8 fs-4">This is where you will view and manage payments and subscriptions.</p>
            </div>
        </div>

        <!-- Placeholder for payment list -->
        <div class="row">
            <div class="col">
                <p>A list of payments will be displayed here.</p>
            </div>
        </div>
    </div>
</main>

<?php require_once '../includes/footer.php'; ?>
