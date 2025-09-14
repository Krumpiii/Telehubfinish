<?php
require_once 'db.php';
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
$username = $_SESSION['username'];
// Fetch booking count
require_once 'db.php';
$conn = getDbConnection();
$res = $conn->query('SELECT COUNT(*) as cnt FROM bookings');
$booking_count = 0;
if ($res && ($row = $res->fetch_assoc())) {
    $booking_count = $row['cnt'];
}
$conn->close();
// Check if user is admin
require_once 'main_db.php';
$mainConn = getMainDbConnection();
    $stmt = $mainConn->prepare('SELECT is_admin FROM users WHERE BINARY username=?');
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->bind_result($is_admin);
$stmt->fetch();
$mainConn->close();

// Handle mobile navigation
$current_page = isset($_GET['page']) ? $_GET['page'] : 'chats';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Telegram Hub</title>
    <link rel="stylesheet" href="styles.css">
    <script>
    window.CURRENT_USERNAME = <?= json_encode($username) ?>;
    </script>
    <style>
    .sidebar h2 {
        font-size: 1.05rem;
        margin-bottom: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #00eaff;
        padding-bottom: 0.2rem;
    }
    .sidebar .sidebar-divider {
        border: none;
        border-top: 1.5px solid #232946;
        margin: 0 0 1.1rem 0;
    }
    .sidebar .sidebar-welcome {
        font-size: 0.97rem;
        color: #b0b8c1;
        margin-bottom: 1.5rem;
        line-height: 1.5;
    }
    .sidebar .sidebar-welcome b {
        color: #00eaff;
    }
    .chat-main {
        display: flex;
        gap: 2.2rem;
        min-height: 400px;
    }
    .chat-users-list {
        min-width: 170px;
        max-width: 210px;
        background: #20222b;
        border-radius: 8px;
        box-shadow: 0 1.5px 8px #0006;
        padding: 1rem 0.5rem;
        overflow-y: auto;
        height: 420px;
    }
    .chat-users-list h5 {
        color: #00eaff;
        font-size: 1.01rem;
        margin: 0 0 0.7rem 0.7rem;
        font-weight: 600;
    }
    .chat-user-item {
        padding: 0.5rem 1rem;
        border-radius: 6px;
        color: #e0e0e0;
        cursor: pointer;
        margin-bottom: 0.2rem;
        font-size: 0.98rem;
        transition: background 0.16s, color 0.16s;
    }
    .chat-user-item.active, .chat-user-item:hover {
        background: #232946;
        color: #00eaff;
    }
    .chat-panel {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 1.2rem;
    }
    .chat-history {
        /* Remove all inline height and padding settings so styles.css takes over */
    }
    .chat-message {
        margin-bottom: 0.7rem;
        font-size: 0.97rem;
    }
    .chat-message.me {
        color: #00ffb3;
        text-align: right;
    }
    .chat-send-form {
        display: flex;
        gap: 0.7rem;
        align-items: center;
    }
    .chat-send-form input[type="text"] {
        flex: 1;
        min-width: 0;
    }
    .booking-panel {
        min-width: 260px;
        max-width: 340px;
        background: #20222b;
        border-radius: 8px;
        box-shadow: 0 1.5px 8px #0006;
        padding: 1.1rem 1.2rem;
        font-size: 0.97rem;
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
        height: fit-content;
    }
    .booking-panel h5 {
        color: #00eaff;
        font-size: 1.01rem;
        margin: 0 0 0.5rem 0;
        font-weight: 600;
    }
    .bookings-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
        padding: 1rem;
    }
    .booking-card {
        background: #232946;
        border-radius: 8px;
        padding: 1.2rem;
        box-shadow: 0 1.5px 8px #0006;
        display: flex;
        flex-direction: column;
        gap: 0.8rem;
    }
    .booking-card h4 {
        color: #00eaff;
        font-size: 1.1rem;
        margin: 0 0 0.5rem 0;
        font-weight: 600;
    }
    .booking-card p {
        color: #e0e0e0;
        font-size: 0.95rem;
        margin: 0;
    }
    .booking-card .status {
        color: #00ffb3;
        font-weight: 600;
    }
    .booking-card .actions {
        display: flex;
        gap: 0.8rem;
        margin-top: 0.8rem;
    }
    .booking-card .actions button {
        padding: 0.5rem 1rem;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 600;
        transition: background 0.16s, color 0.16s;
    }
    .booking-card .actions button:hover {
        background: #232946;
        color: #00eaff;
    }
    
    /* AutoShop Styles */
    .autoshop-container {
        display: flex;
        gap: 2rem;
        margin-top: 1rem;
        justify-content: center;
        align-items: flex-start;
    }
    .autoshop-panel {
        background: #20222b;
        border-radius: 8px;
        box-shadow: 0 1.5px 8px #0006;
        padding: 1.5rem;
        min-width: 300px;
        max-width: 400px;
        border: 1px solid #232946;
    }
    .autoshop-panel h4 {
        color: #00eaff;
        font-size: 1.1rem;
        margin: 0 0 1rem 0;
        font-weight: 600;
    }
    .product-form {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    .form-group label {
        color: #e0e0e0;
        font-size: 0.95rem;
        font-weight: 500;
    }
    .form-group input, .form-group select, .form-group textarea {
        padding: 0.6rem 0.8rem;
        border: 1.5px solid #232946;
        border-radius: 6px;
        background: #23242b;
        color: #e0e0e0;
        font-size: 0.95rem;
        transition: border 0.2s, box-shadow 0.2s;
        font-family: inherit;
    }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
        outline: none;
        border: 1.5px solid #00eaff;
        box-shadow: 0 0 0 2px #00eaff44;
    }
    .form-group select {
        cursor: pointer;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23e0e0e0' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.8rem center;
        background-size: 1rem;
        padding-right: 2.5rem;
        appearance: none;
    }
    .form-group textarea {
        resize: vertical;
        min-height: 120px;
        line-height: 1.4;
    }
    .category-management {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    .category-management select {
        flex: 1;
    }
    .category-btn {
        background: #00eaff;
        color: #181a20;
        border: none;
        border-radius: 4px;
        padding: 0.4rem 0.6rem;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }
    .category-btn:hover {
        background: #00b8d9;
    }
    .category-btn.remove {
        background: #ff3c7e;
        color: white;
    }
    .category-btn.remove:hover {
        background: #e91e63;
    }
    .add-product-btn {
        background: #00eaff;
        color: #181a20;
        border: none;
        border-radius: 6px;
        padding: 0.7rem 1.2rem;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }
    .add-product-btn:hover {
        background: #00b8d9;
    }
    .products-list-container {
        flex: 1;
        background: #20222b;
        border-radius: 8px;
        box-shadow: 0 1.5px 8px #0006;
        padding: 1.2rem;
        border: 1px solid #232946;
        max-width: 350px;
    }
    .products-list-container h4 {
        color: #00eaff;
        font-size: 1rem;
        margin: 0 0 0.8rem 0;
        font-weight: 600;
    }
    .products-list {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
        max-height: 400px;
        overflow-y: auto;
    }
    .product-item {
        background: #232946;
        border-radius: 6px;
        padding: 0.8rem;
        border: 1px solid #2a2d3a;
        transition: border 0.2s, box-shadow 0.2s;
    }
    .product-item:hover {
        border: 1px solid #00eaff;
        box-shadow: 0 2px 8px #00eaff22;
    }
    .product-header {
        display: flex;
        align-items: center;
        margin-bottom: 0.4rem;
    }
    .product-category {
        color: #00eaff;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .product-message {
        color: #e0e0e0;
        font-size: 0.85rem;
        margin-bottom: 0.2rem;
        line-height: 1.3;
    }
    .product-date {
        color: #888;
        font-size: 0.75rem;
    }
    
    /* Mobile Responsive AutoShop */
    @media (max-width: 900px) {
        .chat-main { flex-direction: column; gap: 1.2rem; }
        .booking-panel { max-width: 100%; min-width: 0; }
        .chat-users-list { max-width: 100%; min-width: 0; height: auto; }
        .autoshop-container { 
            flex-direction: column; 
            gap: 1.5rem; 
            padding: 0 1rem;
        }
        .autoshop-panel { 
            max-width: 100%; 
            min-width: 0; 
            padding: 1rem;
        }
        .products-list-container {
            max-width: 100%;
            padding: 1rem;
        }
        .category-management {
            flex-direction: column;
            gap: 0.8rem;
            align-items: stretch;
        }
        .category-management select {
            margin-bottom: 0.5rem;
        }
        .category-btn {
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
            justify-content: center;
        }
        .form-group textarea {
            min-height: 100px;
            font-size: 16px; /* Prevents zoom on iOS */
        }
        .product-item {
            padding: 0.7rem;
        }
        .product-message {
            font-size: 0.9rem;
            line-height: 1.4;
        }
    }
    
    @media (max-width: 480px) {
        .autoshop-container {
            padding: 0 0.5rem;
            gap: 1rem;
        }
        .autoshop-panel, .products-list-container {
            padding: 0.8rem;
        }
        .autoshop-panel h4, .products-list-container h4 {
            font-size: 1rem;
            margin-bottom: 0.8rem;
        }
        .form-group label {
            font-size: 0.9rem;
        }
        .form-group input, .form-group select, .form-group textarea {
            padding: 0.7rem;
            font-size: 16px; /* Prevents zoom on iOS */
        }
        .add-product-btn {
            padding: 0.8rem 1.5rem;
            font-size: 1rem;
            width: 100%;
        }
        .category-management {
            gap: 0.6rem;
        }
        .category-btn {
            padding: 0.7rem;
            font-size: 0.85rem;
        }
        .product-item {
            padding: 0.6rem;
        }
        .product-category {
            font-size: 0.85rem;
        }
        .product-message {
            font-size: 0.8rem;
        }
        .product-date {
            font-size: 0.7rem;
        }
    }
    </style>
</head>
<body>
    <!-- Mobile Navigation -->
    <nav class="mobile-nav">
        <div class="mobile-nav-welcome">
            Welcome, <b><?= htmlspecialchars($username) ?></b>.<br>
            You have <b><?= $booking_count ?></b> order<?= $booking_count == 1 ? '' : 's' ?> waiting for you.
        </div>
        <ul>
            <li><a href="?page=chats" id="mobile-nav-chats" class="<?= $current_page === 'chats' ? 'active' : '' ?>">Chats</a></li>
            <li><a href="?page=bookings" id="mobile-nav-bookings" class="<?= $current_page === 'bookings' ? 'active' : '' ?>">Orders</a></li>
            <li><a href="?page=autoshop" id="mobile-nav-autoshop" class="<?= $current_page === 'autoshop' ? 'active' : '' ?>">AutoShop</a></li>
            <?php if ($is_admin): ?>
            <li><a href="admin.php">Admin</a></li>
            <?php endif; ?>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
    
    <div class="sidebar" id="sidebar">
        <h2>Telegram Hub</h2>
        <hr class="sidebar-divider" />
        <div class="sidebar-welcome">
            Welcome, <b><?= htmlspecialchars($username) ?></b>.<br>
            You have <b><?= $booking_count ?></b> order<?= $booking_count == 1 ? '' : 's' ?> waiting for you.
        </div>
        <?php if ($is_admin): ?>
        <a href="admin.php" class="sidebar-admin-btn" style="display:block;margin-bottom:1.2rem;padding:0.5rem 1rem;border-radius:8px;background:#2d5fff;color:#fff;text-align:center;font-weight:600;text-decoration:none;transition:background 0.18s;">Admin Panel</a>
        <?php endif; ?>
        <ul>
            <li><a href="?page=chats" id="nav-chats" class="<?= $current_page === 'chats' ? 'active' : '' ?>">Chats</a></li>
            <li><a href="?page=bookings" id="nav-bookings" class="<?= $current_page === 'bookings' ? 'active' : '' ?>">Orders</a></li>
            <li><a href="?page=autoshop" id="nav-autoshop" class="<?= $current_page === 'autoshop' ? 'active' : '' ?>">AutoShop</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
    <div class="main-content">
        <div id="section-chats" class="section <?= $current_page === 'chats' ? 'active' : '' ?>">
            <h3>Chats</h3>
            <div class="chat-main">
                <div class="chat-users-list" id="chat-users-list">
                    <h5>Users</h5>
                    <div id="chat-users"></div>
                </div>
                <div class="chat-panel" style="flex:2;min-width:0;">
                    <div id="chat-actions-bar" class="chat-actions-bar" style="display:none;">
                        <button class="chat-action-btn" title="Block User">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zM4 12c0-4.42 3.58-8 8-8 1.85 0 3.55.63 4.9 1.69L5.69 16.9C4.63 15.55 4 13.85 4 12zm8 8c-1.85 0-3.55-.63-4.9-1.69L18.31 7.1C19.37 8.45 20 10.15 20 12c0 4.42-3.58 8-8 8z" stroke="#ff3c7e" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <button class="chat-action-btn" title="Unblock User">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" stroke="#00ffb3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <button class="chat-action-btn" title="Ping User">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke="#00eaff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <button class="chat-action-btn" title="Payment">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4" stroke="#ffd700" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3 5v14a2 2 0 0 0 2 2h16v-5" stroke="#ffd700" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="18" cy="12" r="2" stroke="#ffd700" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                    <div id="chat-history" class="chat-history"></div>
                    <form id="chat-send-form" class="chat-send-form" style="display:none;">
                        <input type="text" id="chat-message-input" placeholder="Type a message..." autocomplete="off" />
                        <button type="submit">Send</button>
                    </form>
                </div>
                <div class="chat-side-panel" style="display:flex;flex-direction:column;gap:0.7rem;min-width:260px;max-width:340px;">
                    <div id="booking-panel" class="booking-panel" style="margin-bottom:0;"></div>
                    <div id="booking-photo-panel" class="booking-panel" style="display:none;margin-bottom:0;"></div>
                </div>
            </div>
        </div>
        <div id="section-bookings" class="section <?= $current_page === 'bookings' ? 'active' : '' ?>">
            <h3>Orders</h3>
            <div id="bookings-list" class="bookings-grid">Loading orders...</div>
        </div>
        <div id="section-autoshop" class="section <?= $current_page === 'autoshop' ? 'active' : '' ?>">
            <h3>AutoShop</h3>
            <div id="autoshop-list" class="bookings-grid">Loading AutoShop...</div>
        </div>
    </div>
    
    <!-- Add Product Modal -->
    <div id="add-product-modal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(24,26,32,0.85);z-index:1000;align-items:center;justify-content:center;">
        <div style="background:#20222b;border-radius:12px;padding:2rem;min-width:500px;max-width:600px;box-shadow:0 8px 32px #0008;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
                <h3 style="color:#00eaff;margin:0;font-size:1.2rem;">Add New Product</h3>
                <button onclick="closeAddProductModal()" style="background:none;border:none;color:#888;font-size:1.5rem;cursor:pointer;padding:0;width:30px;height:30px;display:flex;align-items:center;justify-content:center;">&times;</button>
            </div>
            <form id="add-product-form" class="product-form">
                <div class="form-group">
                    <label for="product-category">Category:</label>
                    <div class="category-management">
                        <select id="product-category" name="category" required>
                            <option value="">Select category...</option>
                            <option value="Food">Food</option>
                            <option value="Electronics">Electronics</option>
                            <option value="Clothing">Clothing</option>
                            <option value="Books">Books</option>
                            <option value="Home & Garden">Home & Garden</option>
                            <option value="Sports">Sports</option>
                            <option value="Beauty">Beauty</option>
                            <option value="Toys">Toys</option>
                            <option value="Other">Other</option>
                        </select>
                        <button type="button" class="category-btn" id="add-category-btn" title="Add New Category">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none">
                                <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Add
                        </button>
                        <button type="button" class="category-btn remove" id="remove-category-btn" title="Remove Selected Category">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none">
                                <path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6M10 11v6M14 11v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="product-message">Stock Message:</label>
                    <textarea id="product-message" name="message" placeholder="Enter your stock batch details here...&#10;&#10;Example:&#10;Banana - 50 units&#10;Fresh from farm&#10;Price: $2.99/lb&#10;Available until: 2024-09-20" required></textarea>
                </div>
                <div style="display:flex;gap:1rem;justify-content:flex-end;margin-top:1.5rem;">
                    <button type="button" onclick="closeAddProductModal()" style="background:transparent;color:#e0e0e0;border:1px solid #2a2d3a;border-radius:6px;padding:0.7rem 1.5rem;font-size:0.95rem;font-weight:600;cursor:pointer;transition:all 0.2s;">Cancel</button>
                    <button type="submit" class="add-product-btn">Add Product</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Balance Management Modal -->
    <div id="balance-modal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(24,26,32,0.85);z-index:1000;align-items:center;justify-content:center;">
        <div style="background:#20222b;border-radius:12px;padding:2rem;min-width:400px;max-width:500px;box-shadow:0 8px 32px #0008;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
                <h3 style="color:#00eaff;margin:0;font-size:1.2rem;">Balance Management</h3>
                <button id="close-balance-modal" style="background:none;border:none;color:#888;font-size:1.5rem;cursor:pointer;padding:0;width:30px;height:30px;display:flex;align-items:center;justify-content:center;">&times;</button>
            </div>
            <div id="balance-content" style="text-align:center;">
                <div style="margin-bottom:1.5rem;">
                    <div style="color:#e0e0e0;font-size:0.9rem;margin-bottom:0.5rem;">Current Balance</div>
                    <div id="current-balance" style="color:#00ffb3;font-size:2rem;font-weight:bold;margin-bottom:1rem;">Loading...</div>
                </div>
                <div style="display:flex;gap:1rem;justify-content:center;">
                    <button id="add-balance-btn" class="balance-action-btn" title="Add Balance">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                            <path d="M12 5v14M5 12h14" stroke="#00ffb3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <button id="remove-balance-btn" class="balance-action-btn" title="Remove Balance">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                            <path d="M5 12h14" stroke="#ff3c7e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="scripts.js"></script>
    <script src="chat_ui.js"></script>
</body>
</html> 