<?php
require_once 'db.php';
require_once 'main_db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

$product_id = intval($_POST['product_id'] ?? 0);

if (!$product_id) {
    echo json_encode(['success' => false, 'error' => 'Product ID is required']);
    exit;
}

try {
    // Get product details before deletion for webhook
    $conn = getDbConnection();
    $stmt = $conn->prepare('SELECT category, message FROM product WHERE id = ?');
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Product not found');
    }
    
    $product = $result->fetch_assoc();
    $category = $product['category'];
    $message = $product['message'];
    
    // Delete the product
    $stmt = $conn->prepare('DELETE FROM product WHERE id = ?');
    $stmt->bind_param('i', $product_id);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to delete product: ' . $conn->error);
    }
    
    $stmt->close();
    $conn->close();
    
    // Get user's webhook
    $username = $_SESSION['username'];
    $mainConn = getMainDbConnection();
    $stmt = $mainConn->prepare('SELECT n8n_webhook FROM users WHERE BINARY username=?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->bind_result($webhook);
    $stmt->fetch();
    $stmt->close();
    $mainConn->close();
    
    // Send webhook if configured
    if ($webhook) {
        $webhook_message = "/autoshop - " . $category . " - " . $message . " (DELETED)";
        $url = $webhook . '?message=' . urlencode($webhook_message);
        
        $opts = [
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n"
            ]
        ];
        $context = stream_context_create($opts);
        @file_get_contents($url, false, $context);
    }
    
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
