<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$stmt = $pdo->query('SELECT p.*, t.name AS property_type FROM properties p JOIN property_types t ON p.property_type_id = t.id ORDER BY p.is_featured DESC, p.id DESC');
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Properties | RealEstateAI</title>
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
                <h1 class="h3">Property Management</h1>
                <p class="text-muted mb-0">Add, edit or remove listing content.</p>
            </div>
            <a class="btn btn-primary" href="add_property.php">Add New Property</a>
        </div>

        <?php if (empty($properties)): ?>
            <div class="alert alert-warning">No properties found. Add your first listing.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Type</th>
                            <th>City</th>
                            <th>Price</th>
                            <th>Featured</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($properties as $property): ?>
                            <tr>
                                <td><?= sanitize($property['title']) ?></td>
                                <td><?= sanitize($property['property_type']) ?></td>
                                <td><?= sanitize($property['city']) ?></td>
                                <td><?= sanitize(formatCurrency($property['price'])) ?></td>
                                <td><?= $property['is_featured'] ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
                                <td>
                                    <a class="btn btn-sm btn-secondary" href="edit_property.php?id=<?= $property['id'] ?>">Edit</a>
                                    <a class="btn btn-sm btn-danger delete-link" href="delete_property.php?id=<?= $property['id'] ?>">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/scripts.js"></script>
</body>

</html>