<?php
// update_customer.php - Update a customer
require_once 'blackbox-output-code-8W639KWSHX.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Customer ID is required']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE customers SET name = ?, email = ?, phone = ?, address = ? WHERE id = ?");
    $stmt->execute([$data['name'], $data['email'], $data['phone'], $data['address'], $data['id']]);
    echo json_encode(['message' => 'Customer updated successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
