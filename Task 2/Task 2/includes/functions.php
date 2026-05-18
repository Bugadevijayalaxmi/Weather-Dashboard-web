<?php
require_once __DIR__ . '/db.php';

function isAdminLoggedIn()
{
    return !empty($_SESSION['admin_logged_in']);
}

function requireAdmin()
{
    if (!isAdminLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function sanitize($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function getPropertyTypes()
{
    global $pdo;
    $stmt = $pdo->query('SELECT id, name FROM property_types ORDER BY name');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProperty($id)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT p.*, t.name AS property_type FROM properties p JOIN property_types t ON p.property_type_id = t.id WHERE p.id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function buildImageUrl($fileName)
{
    return $fileName ? 'uploads/' . basename($fileName) : 'https://via.placeholder.com/800x450?text=No+Image';
}

function formatCurrency($value)
{
    return '$' . number_format($value, 0, '.', ',');
}
