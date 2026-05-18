<?php
require_once __DIR__ . '/includes/functions.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$type = isset($_GET['type']) ? intval($_GET['type']) : 0;

$filterSql = 'WHERE 1=1';
$params = [];

if ($search !== '') {
    $filterSql .= ' AND (p.title LIKE :search OR p.city LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

if ($type > 0) {
    $filterSql .= ' AND p.property_type_id = :type';
    $params['type'] = $type;
}

$sql = 'SELECT p.*, t.name AS property_type FROM properties p JOIN property_types t ON p.property_type_id = t.id ' . $filterSql . ' ORDER BY p.is_featured DESC, p.id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
$propertyTypes = getPropertyTypes();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Real Estate Listings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">RealEstateAI</a>
            <a class="btn btn-outline-primary" href="admin/login.php">Admin</a>
        </div>
    </nav>
    <div class="container py-5">
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <h1 class="mb-2">Find your next property</h1>
                <p class="text-muted">Browse apartments, villas, houses and land listings with AI-powered property details.</p>
            </div>
            <div class="col-md-4">
                <form class="row g-2" method="get" action="index.php">
                    <div class="col-12">
                        <input type="text" name="search" class="form-control" placeholder="Search by city or title" value="<?= sanitize($search) ?>">
                    </div>
                    <div class="col-12">
                        <select name="type" class="form-select">
                            <option value="0">All property types</option>
                            <?php foreach ($propertyTypes as $typeOption): ?>
                                <option value="<?= $typeOption['id'] ?>" <?= $typeOption['id'] === $type ? 'selected' : '' ?>><?= sanitize($typeOption['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 d-grid">
                        <button class="btn btn-primary" type="submit">Filter Listings</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if (empty($properties)): ?>
            <div class="alert alert-warning">No properties found. Try a different search or filter.</div>
        <?php endif; ?>

        <div class="row g-4">
            <?php foreach ($properties as $property): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card property-card h-100 shadow-sm">
                        <img src="<?= sanitize(buildImageUrl($property['featured_image'])) ?>" class="card-img-top" alt="<?= sanitize($property['title']) ?>">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <?php if ($property['is_featured']): ?>
                                    <span class="badge bg-success me-1">Featured</span>
                                <?php endif; ?>
                                <span class="badge bg-secondary"><?= sanitize($property['property_type']) ?></span>
                            </div>
                            <h5 class="card-title"><?= sanitize($property['title']) ?></h5>
                            <p class="card-text text-muted mb-1"><strong><?= sanitize(formatCurrency($property['price'])) ?></strong></p>
                            <p class="card-text mb-3"><i class="bi bi-geo-alt-fill"></i> <?= sanitize($property['city']) ?></p>
                            <a href="property.php?id=<?= $property['id'] ?>" class="btn btn-primary mt-auto">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>