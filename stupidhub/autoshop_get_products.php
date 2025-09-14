<?php
require_once 'db.php';

header('Content-Type: application/json');

try {
    $conn = getDbConnection();
    $stmt = $conn->prepare('SELECT id, category, message, created_at FROM product ORDER BY created_at DESC');
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            'id' => $row['id'],
            'category' => $row['category'],
            'message' => $row['message'],
            'created_at' => $row['created_at']
        ];
    }
    
    $stmt->close();
    $conn->close();
    
    echo json_encode(['success' => true, 'products' => $products]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
