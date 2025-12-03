<?php
// update_product.php - Update a product
require_once 'blackbox-output-code-8W639KWSHX.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Product ID is required']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, quantity = ?, category = ?, image_url = ? WHERE id = ?");
    $stmt->execute([$data['name'], $data['description'], $data['price'], $data['quantity'], $data['category'], $data['image_url'] ?? '', $data['id']]);
    echo json_encode(['message' => 'Product updated successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
