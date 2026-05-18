<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$property = getProperty($id);
if (!$property) {
    header('Location: properties.php');
    exit;
}

$propertyTypes = getPropertyTypes();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $propertyTypeId = intval($_POST['property_type_id'] ?? 0);
    $city = trim($_POST['city'] ?? '');
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $imageName = $property['featured_image'];

    if (!$title || !$description || !$price || !$propertyTypeId || !$city) {
        $error = 'Please fill in all required fields.';
    } else {
        if (!empty($_FILES['featured_image']['name'])) {
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($_FILES['featured_image']['type'], $allowed)) {
                $error = 'Only JPG, PNG and WEBP images are allowed.';
            } elseif ($_FILES['featured_image']['error'] !== UPLOAD_ERR_OK) {
                $error = 'Image upload failed.';
            } else {
                if ($imageName && file_exists(UPLOAD_DIR . $imageName)) {
                    unlink(UPLOAD_DIR . $imageName);
                }
                $imageName = uniqid('prop_', true) . '_' . basename($_FILES['featured_image']['name']);
                move_uploaded_file($_FILES['featured_image']['tmp_name'], UPLOAD_DIR . $imageName);
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare('UPDATE properties SET title = :title, description = :description, price = :price, property_type_id = :property_type_id, city = :city, featured_image = :featured_image, is_featured = :is_featured WHERE id = :id');
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'price' => $price,
                'property_type_id' => $propertyTypeId,
                'city' => $city,
                'featured_image' => $imageName,
                'is_featured' => $isFeatured,
                'id' => $id,
            ]);
            header('Location: properties.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Property | RealEstateAI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Admin Dashboard</a>
            <div>
                <a class="btn btn-outline-light btn-sm me-2" href="properties.php">Back</a>
                <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="mb-4">Edit Property</h2>
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= sanitize($error) ?></div>
                        <?php endif; ?>
                        <form method="post" enctype="multipart/form-data" id="propertyForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" name="title" id="title" value="<?= sanitize($_POST['title'] ?? $property['title']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Property Type</label>
                                    <select class="form-select" name="property_type_id" id="propertyType" required>
                                        <option value="">Select type</option>
                                        <?php foreach ($propertyTypes as $type): ?>
                                            <option value="<?= $type['id'] ?>" <?= intval($_POST['property_type_id'] ?? $property['property_type_id']) === $type['id'] ? 'selected' : '' ?>><?= sanitize($type['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" name="city" id="city" value="<?= sanitize($_POST['city'] ?? $property['city']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Price</label>
                                    <input type="number" step="0.01" class="form-control" name="price" value="<?= sanitize($_POST['price'] ?? $property['price']) ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="description" id="description" rows="6" required><?= sanitize($_POST['description'] ?? $property['description']) ?></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="button" id="generateDescription" class="btn btn-outline-primary">Generate AI Description</button>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Featured Image</label>
                                    <input class="form-control" type="file" name="featured_image" id="featuredImage" accept="image/*">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Featured</label>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured" <?= isset($_POST['is_featured']) || $property['is_featured'] ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="isFeatured">Mark as featured</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <?php if ($property['featured_image']): ?>
                                        <p class="mb-2">Current Image:</p>
                                        <img src="<?= sanitize(buildImageUrl($property['featured_image'])) ?>" class="img-fluid rounded mb-3" alt="Current image">
                                    <?php endif; ?>
                                    <img src="" id="imagePreview" class="img-fluid rounded shadow-sm d-none" alt="Image preview">
                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-success">Update Property</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/scripts.js"></script>
</body>

</html>