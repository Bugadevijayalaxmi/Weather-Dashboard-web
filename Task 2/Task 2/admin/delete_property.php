<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id) {
    $stmt = $pdo->prepare('SELECT featured_image FROM properties WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $property = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($property) {
        if ($property['featured_image'] && file_exists(UPLOAD_DIR . $property['featured_image'])) {
            unlink(UPLOAD_DIR . $property['featured_image']);
        }
        $stmt = $pdo->prepare('DELETE FROM properties WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
header('Location: properties.php');
exit;
