<?php
require_once 'db.php';

try {
    $conn = getDbConnection();
    $stmt = $conn->prepare('SELECT id, category, message, created_at FROM product ORDER BY created_at DESC');
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo '<div class="booking-card" style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                <h4 style="color: #00eaff; margin-bottom: 1rem;">Welcome to AutoShop!</h4>
                <p style="color: #e0e0e0; margin-bottom: 2rem;">No products found. Add your first product to get started.</p>
                <button onclick="showAddProductModal()" style="background: #00eaff; color: #181a20; border: none; border-radius: 6px; padding: 0.8rem 2rem; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.2s;">
                    Add Your First Product
                </button>
              </div>';
    } else {
        while ($row = $result->fetch_assoc()) {
            $message = htmlspecialchars($row['message']);
            $message_display = nl2br($message);
            $created_date = date('M j, Y g:i A', strtotime($row['created_at']));
            
            echo '<div class="booking-card autoshop-product-card">
                    <div class="booking-card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h4 class="booking-card-title" style="color: #00eaff; margin: 0;">' . htmlspecialchars($row['category']) . '</h4>
                        <span style="color: #888; font-size: 0.9rem;">' . $created_date . '</span>
                    </div>
                    <div class="booking-card-details" style="color: #e0e0e0; line-height: 1.5; margin-bottom: 1rem;">
                        ' . $message_display . '
                    </div>
                    <div class="booking-card-actions" style="display: flex; gap: 0.8rem; margin-top: 1rem;">
                        <button onclick="editProduct(' . $row['id'] . ')" style="background: #00eaff; color: #181a20; border: none; border-radius: 6px; padding: 0.5rem 1rem; font-size: 0.9rem; font-weight: 600; cursor: pointer; transition: background 0.2s;">
                            Edit
                        </button>
                        <button onclick="deleteProduct(' . $row['id'] . ')" style="background: #ff3c7e; color: white; border: none; border-radius: 6px; padding: 0.5rem 1rem; font-size: 0.9rem; font-weight: 600; cursor: pointer; transition: background 0.2s;">
                            Delete
                        </button>
                    </div>
                  </div>';
        }
        
        // Add Product button
        echo '<div class="booking-card" style="grid-column: 1 / -1; text-align: center; padding: 2rem; border: 2px dashed #00eaff; background: rgba(0, 234, 255, 0.05);">
                <h4 style="color: #00eaff; margin-bottom: 1rem;">Add New Product</h4>
                <p style="color: #e0e0e0; margin-bottom: 1.5rem;">Click the button below to add a new product to your AutoShop</p>
                <button onclick="showAddProductModal()" style="background: #00eaff; color: #181a20; border: none; border-radius: 6px; padding: 0.8rem 2rem; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.2s;">
                    + Add New Product
                </button>
              </div>';
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    echo '<div class="booking-card" style="grid-column: 1 / -1; text-align: center; padding: 2rem; background: #ff3c7e22; border: 1px solid #ff3c7e;">
            <h4 style="color: #ff3c7e; margin-bottom: 1rem;">Error Loading Products</h4>
            <p style="color: #e0e0e0;">' . htmlspecialchars($e->getMessage()) . '</p>
          </div>';
}
?>
