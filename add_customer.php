<?php
// add_customer.php - Add a new customer
require_once 'blackbox-output-code-8W639KWSHX.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['name'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Name is required']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO customers (name, email, phone, address) VALUES (?, ?, ?, ?)");
    $stmt->execute([$data['name'], $data['email'] ?? '', $data['phone'] ?? '', $data['address'] ?? '']);
    echo json_encode(['message' => 'Customer added successfully', 'id' => $pdo->lastInsertId()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
