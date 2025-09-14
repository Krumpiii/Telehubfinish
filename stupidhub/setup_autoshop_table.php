<?php
require_once 'db.php';

echo "<h2>AutoShop Database Setup</h2>";

try {
    $conn = getDbConnection();
    
    // Create the product table
    $sql = "CREATE TABLE IF NOT EXISTS product (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✅ Product table created successfully!</p>";
        
        // Check if table exists and show structure
        $result = $conn->query("DESCRIBE product");
        if ($result) {
            echo "<h3>Table Structure:</h3>";
            echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
        // Test insert a sample product
        $stmt = $conn->prepare("INSERT INTO product (category, message) VALUES (?, ?)");
        $test_category = "Test Category";
        $test_message = "This is a test product to verify the table works correctly.";
        $stmt->bind_param('ss', $test_category, $test_message);
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>✅ Test product inserted successfully!</p>";
            
            // Show the test product
            $result = $conn->query("SELECT * FROM product WHERE category = 'Test Category'");
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                echo "<h3>Test Product:</h3>";
                echo "<div style='background: #f0f0f0; padding: 10px; border-radius: 5px; margin: 10px 0;'>";
                echo "<strong>ID:</strong> " . $row['id'] . "<br>";
                echo "<strong>Category:</strong> " . htmlspecialchars($row['category']) . "<br>";
                echo "<strong>Message:</strong> " . htmlspecialchars($row['message']) . "<br>";
                echo "<strong>Created:</strong> " . $row['created_at'] . "<br>";
                echo "</div>";
            }
            
            // Clean up test product
            $conn->query("DELETE FROM product WHERE category = 'Test Category'");
            echo "<p style='color: blue;'>ℹ️ Test product cleaned up</p>";
        } else {
            echo "<p style='color: red;'>❌ Failed to insert test product: " . $conn->error . "</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Error creating product table: " . $conn->error . "</p>";
    }
    
    $conn->close();
    echo "<p style='color: green; font-weight: bold;'>🎉 AutoShop setup complete! You can now use the AutoShop feature in your hub.</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
