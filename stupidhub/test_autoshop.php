<?php
// Simple test file to verify AutoShop functionality
require_once 'db.php';

echo "<h2>AutoShop Test</h2>";

try {
    // Test database connection
    $conn = getDbConnection();
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    
    // Test if product table exists
    $result = $conn->query("SHOW TABLES LIKE 'product'");
    if ($result->num_rows > 0) {
        echo "<p style='color: green;'>✓ Product table exists</p>";
        
        // Test table structure
        $result = $conn->query("DESCRIBE product");
        echo "<h3>Product Table Structure:</h3><ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li><strong>" . $row['Field'] . "</strong> - " . $row['Type'] . "</li>";
        }
        echo "</ul>";
        
        // Test inserting a sample product
        $stmt = $conn->prepare("INSERT INTO product (category, message) VALUES (?, ?)");
        $test_category = "Test Category";
        $test_message = "Test Product";
        $stmt->bind_param('ss', $test_category, $test_message);
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>✓ Test product inserted successfully</p>";
            
            // Test retrieving products
            $result = $conn->query("SELECT * FROM product ORDER BY created_at DESC LIMIT 5");
            echo "<h3>Recent Products:</h3><ul>";
            while ($row = $result->fetch_assoc()) {
                echo "<li><strong>" . htmlspecialchars($row['category']) . "</strong> - " . htmlspecialchars($row['message']) . " (ID: " . $row['id'] . ")</li>";
            }
            echo "</ul>";
            
            // Clean up test product
            $conn->query("DELETE FROM product WHERE category = 'Test Category' AND message = 'Test Product'");
            echo "<p style='color: blue;'>ℹ Test product cleaned up</p>";
        } else {
            echo "<p style='color: red;'>✗ Failed to insert test product: " . $conn->error . "</p>";
        }
        
    } else {
        echo "<p style='color: red;'>✗ Product table does not exist. Please run the setup first.</p>";
        echo "<p>To create the table, you can run this SQL command in your database:</p>";
        echo "<pre style='background: #f0f0f0; padding: 10px; border-radius: 5px;'>";
        echo "CREATE TABLE IF NOT EXISTS product (\n";
        echo "    id INT AUTO_INCREMENT PRIMARY KEY,\n";
        echo "    category VARCHAR(255) NOT NULL,\n";
        echo "    message VARCHAR(500) NOT NULL,\n";
        echo "    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n";
        echo "    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP\n";
        echo ");";
        echo "</pre>";
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>AutoShop Files Created:</h3>";
echo "<ul>";
echo "<li>autoshop_add_product.php - Add new products</li>";
echo "<li>autoshop_get_products.php - Retrieve products list</li>";
echo "<li>autoshop_delete_product.php - Delete products</li>";
echo "<li>Updated dashboard.php with AutoShop tab and UI</li>";
echo "<li>Updated scripts.js with AutoShop functionality</li>";
echo "</ul>";

echo "<h3>Webhook Integration:</h3>";
echo "<p>When products are added or deleted, webhooks are sent in the format:</p>";
echo "<pre style='background: #f0f0f0; padding: 10px; border-radius: 5px;'>";
echo "/autoshop - {category} - {message}";
echo "</pre>";
echo "<p>For deletions, the message includes '(DELETED)' at the end.</p>";
?>
