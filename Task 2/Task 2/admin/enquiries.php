<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$stmt = $pdo->query('SELECT e.*, p.title AS property_title FROM enquiries e JOIN properties p ON e.property_id = p.id ORDER BY e.created_at DESC');
$enquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enquiries | RealEstateAI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Admin Dashboard</a>
            <div>
                <a class="btn btn-outline-light btn-sm me-2" href="dashboard.php">Dashboard</a>
                <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3">Customer Enquiries</h1>
                <p class="text-muted mb-0">Review enquiries submitted from the property detail pages.</p>
            </div>
        </div>
        <?php if (empty($enquiries)): ?>
            <div class="alert alert-warning">No enquiries yet.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Property</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($enquiries as $enquiry): ?>
                            <tr>
                                <td><?= sanitize($enquiry['property_title']) ?></td>
                                <td><?= sanitize($enquiry['name']) ?></td>
                                <td><?= sanitize($enquiry['mobile']) ?></td>
                                <td><?= sanitize($enquiry['email']) ?></td>
                                <td><?= nl2br(sanitize($enquiry['message'])) ?></td>
                                <td><?= sanitize($enquiry['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>