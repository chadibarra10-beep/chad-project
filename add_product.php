<?php
// add_product.php - Add a new product
require_once 'blackbox-output-code-8W639KWSHX.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['name']) || !isset($data['price']) || !isset($data['quantity'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, quantity, category, image_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$data['name'], $data['description'] ?? '', $data['price'], $data['quantity'], $data['category'] ?? '', $data['image_url'] ?? '']);
    echo json_encode(['message' => 'Product added successfully', 'id' => $pdo->lastInsertId()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
