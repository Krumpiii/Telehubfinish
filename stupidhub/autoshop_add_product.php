<?php
require_once 'db.php';
require_once 'main_db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

$category = trim($_POST['category'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($category) || empty($message)) {
    echo json_encode(['success' => false, 'error' => 'Category and message are required']);
    exit;
}

// Validate category is not empty after trimming
if ($category === '') {
    echo json_encode(['success' => false, 'error' => 'Please select a valid category']);
    exit;
}

try {
    // Insert product into database
    $conn = getDbConnection();
    $stmt = $conn->prepare('INSERT INTO product (category, message) VALUES (?, ?)');
    $stmt->bind_param('ss', $category, $message);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to insert product: ' . $conn->error);
    }
    
    $product_id = $conn->insert_id;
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
        $webhook_message = "/autoshop - " . $category . " - " . $message;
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
    
    echo json_encode(['success' => true, 'product_id' => $product_id]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
