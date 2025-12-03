<?php
// get_reservations.php - Get all reservations with customer and product names
require_once 'blackbox-output-code-8W639KWSHX.php';

try {
    $stmt = $pdo->query("SELECT r.*, c.name as customer_name, p.name as product_name FROM reservations r LEFT JOIN customers c ON r.customer_id = c.id LEFT JOIN products p ON r.product_id = p.id ORDER BY r.reservation_date DESC");
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($reservations);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
