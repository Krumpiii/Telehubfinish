<?php
require_once 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get all categories from existing products
    try {
        $conn = getDbConnection();
        $stmt = $conn->prepare('SELECT DISTINCT category FROM product ORDER BY category ASC');
        $stmt->execute();
        $result = $stmt->get_result();
        
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row['category'];
        }
        
        $stmt->close();
        $conn->close();
        
        echo json_encode(['success' => true, 'categories' => $categories]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
?>
