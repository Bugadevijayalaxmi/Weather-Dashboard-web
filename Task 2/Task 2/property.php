<?php
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$property = getProperty($id);

if (!$property) {
    http_response_code(404);
    echo '<p>Property not found.</p>';
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= sanitize($property['title']) ?> | RealEstateAI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">RealEstateAI</a>
            <a class="btn btn-outline-secondary" href="index.php">Back to Listings</a>
        </div>
    </nav>
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <img src="<?= sanitize(buildImageUrl($property['featured_image'])) ?>" class="card-img-top" alt="<?= sanitize($property['title']) ?>">
                    <div class="card-body">
                        <h1 class="card-title mb-3"><?= sanitize($property['title']) ?></h1>
                        <div class="mb-3">
                            <span class="badge bg-secondary"><?= sanitize($property['property_type']) ?></span>
                            <span class="badge bg-info text-dark"><?= sanitize($property['city']) ?></span>
                            <?php if ($property['is_featured']): ?>
                                <span class="badge bg-success">Featured</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="text-primary mb-3"><?= sanitize(formatCurrency($property['price'])) ?></h3>
                        <p><?= nl2br(sanitize($property['description'])) ?></p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#enquiryModal">Send Enquiry</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card p-4 shadow-sm">
                    <h5>Property Summary</h5>
                    <ul class="list-unstyled mb-0">
                        <li><strong>Type:</strong> <?= sanitize($property['property_type']) ?></li>
                        <li><strong>City:</strong> <?= sanitize($property['city']) ?></li>
                        <li><strong>Price:</strong> <?= sanitize(formatCurrency($property['price'])) ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="enquiryForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="enquiryModalLabel">Property Enquiry</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="enquiryAlert"></div>
                        <input type="hidden" name="property_id" value="<?= $property['id'] ?>">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="mobile" class="form-label">Mobile Number</label>
                            <input type="tel" class="form-control" id="mobile" name="mobile" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit Enquiry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/scripts.js"></script>
</body>

</html>