<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$propertyCount = $pdo->query('SELECT COUNT(*) FROM properties')->fetchColumn();
$enquiryCount = $pdo->query('SELECT COUNT(*) FROM enquiries')->fetchColumn();
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard | RealEstateAI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">RealEstateAI Admin</a>
            <div>
                <span class="navbar-text text-white me-3">Hello, <?= sanitize($_SESSION['admin_username']) ?></span>
                <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-6 col-xl-4">
                <div class="card shadow-sm p-4">
                    <h5>Properties</h5>
                    <p class="display-6 mb-0"><?= intval($propertyCount) ?></p>
                    <a href="properties.php" class="stretched-link">Manage properties</a>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card shadow-sm p-4">
                    <h5>Enquiries</h5>
                    <p class="display-6 mb-0"><?= intval($enquiryCount) ?></p>
                    <a href="enquiries.php" class="stretched-link">View enquiries</a>
                </div>
            </div>
            <div class="col-12">
                <div class="alert alert-info">Use the navigation below to manage listings and review customer enquiries.</div>
                <div class="btn-group" role="group">
                    <a class="btn btn-primary" href="properties.php">Properties</a>
                    <a class="btn btn-secondary" href="enquiries.php">Enquiries</a>
                    <a class="btn btn-outline-secondary" href="add_property.php">Add Property</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>