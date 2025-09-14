# AutoShop Feature Documentation

## Overview
The AutoShop feature has been successfully added to the Telegram Hub, allowing users to manage and add products with automatic webhook integration.

## Features Implemented

### 1. Database Changes
- **New Table**: `product`
  - `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
  - `category` (VARCHAR(255), NOT NULL)
  - `message` (VARCHAR(500), NOT NULL)
  - `created_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
  - `updated_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)

### 2. Frontend (Hub)
- **New Tab**: "AutoShop" added next to existing "Orders" tab
- **Product Management Panel**: Rectangle panel for adding new products
- **Product List**: Displays all products with category, message, and creation date
- **Delete Functionality**: Each product can be deleted with confirmation

### 3. Backend & Logic
- **Product Storage**: All products are automatically stored in the SQL `product` table
- **Webhook Integration**: Every product action triggers the existing webhook system
- **Webhook Format**: `/autoshop - {category} - {message}`
- **Deletion Webhook**: `/autoshop - {category} - {message} (DELETED)`

## Files Created/Modified

### New Files:
- `autoshop_add_product.php` - Handles adding new products
- `autoshop_get_products.php` - Retrieves product list
- `autoshop_delete_product.php` - Handles product deletion
- `test_autoshop.php` - Test file to verify functionality

### Modified Files:
- `dashboard.php` - Added AutoShop tab and UI
- `scripts.js` - Added AutoShop functionality and event handlers

## Usage

### Adding a Product:
1. Navigate to the "AutoShop" tab
2. Fill in the "Category" field (e.g., "Electronics", "Food")
3. Fill in the "Message" field (e.g., "Banana", "iPhone 15")
4. Click "Add Product"
5. Product is saved to database and webhook is triggered

### Viewing Products:
- All products are displayed in the right panel
- Shows category, message, and creation date
- Products are sorted by creation date (newest first)

### Deleting Products:
- Click the delete button (trash icon) next to any product
- Confirm deletion in the popup
- Product is removed from database and webhook is triggered

## Webhook Integration

The AutoShop feature seamlessly integrates with the existing webhook system:

- **Webhook URL**: Retrieved from user's `n8n_webhook` setting
- **Format**: `/autoshop - {category} - {message}`
- **Method**: POST request with message parameter
- **Triggers**: Product addition and deletion

## Database Setup

To set up the product table, run this SQL command in your database:

```sql
CREATE TABLE IF NOT EXISTS product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(255) NOT NULL,
    message VARCHAR(500) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## Testing

Run `test_autoshop.php` in your browser to verify:
- Database connection
- Product table existence
- Table structure
- Product insertion/retrieval
- File creation verification

## Mobile Responsiveness

The AutoShop feature is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones

The layout automatically adjusts to smaller screens with the product management panel stacking vertically on mobile devices.

## Security

- All user inputs are properly sanitized
- SQL injection protection with prepared statements
- Session-based authentication required
- CSRF protection through form validation

## Future Enhancements

Potential improvements for future versions:
- Product editing functionality
- Product categories management
- Bulk product operations
- Product search and filtering
- Product images support
- Inventory tracking
