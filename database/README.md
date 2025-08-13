# Baby Bliss Database

This folder contains the database structure and setup files for the Baby Bliss project.

## Files

- `baby_bliss_database.sql` - Complete database schema and sample data
- `README.md` - This documentation file

## Database Structure

The database includes the following tables:

### Core Tables

1. **categories** - Product categories (Clothing, Food, Toys, Sanitation)
2. **products** - Main product information
3. **product_images** - Multiple images per product
4. **product_variants** - Size, color, and other variants

### Customer & Order Tables

5. **customers** - Customer information
6. **orders** - Order headers
7. **order_items** - Individual items in orders

## Sample Data Included

- 4 product categories
- 8+ products with complete details
- Product images and variants
- Sample customer and order data

## Setup Instructions

### Option 1: Automatic Setup (Recommended)

1. Open your browser and go to `http://localhost/BabyBliss/setup.php`
2. Click "Create Database & Import Sample Data"
3. Wait for confirmation message

### Option 2: Manual Setup

1. Start XAMPP (Apache + MySQL)
2. Open phpMyAdmin (`http://localhost/phpmyadmin`)
3. Import the `baby_bliss_database.sql` file
4. The database will be created with all tables and sample data

### Option 3: Command Line

```bash
mysql -u root -p < baby_bliss_database.sql
```

## Database Configuration

Default settings (XAMPP):

- Host: `localhost`
- Username: `root`
- Password: (empty)
- Database: `baby_bliss`

These settings are configured in `config/database.php`

## Features

- **Full product catalog** with categories, descriptions, pricing
- **Product variants** (sizes, colors) stored in separate table
- **Multiple images** per product support
- **Customer management** with orders and order items
- **Flexible design** - easy to add new products and categories

## Usage in PHP Pages

The database connection is handled in `config/database.php` which provides helper functions:

- `getCategories()` - Get all categories
- `getProductsByCategory($category_id)` - Get products by category
- `getProductById($id)` - Get specific product
- `getProductImages($product_id)` - Get product images
- `getProductVariants($product_id, $type)` - Get product variants
- `searchProducts($term)` - Search products

## Adding New Products

You can add new products through phpMyAdmin or by extending the setup script. Each product needs:

1. Entry in `products` table
2. At least one image in `product_images` table
3. Optional variants in `product_variants` table

## Troubleshooting

- **Connection errors**: Check if MySQL is running in XAMPP
- **Permission errors**: Ensure MySQL user has CREATE database privileges
- **Import errors**: Check if SQL file exists and is readable
- **Missing data**: Verify the SQL file completed execution

For support, check the setup.php page which shows connection status and provides setup options.
