# PHP Vending Machine Application

A robust PHP application for a vending machine system with product management, inventory tracking, purchase transactions, and user authentication.

## Features

- **Product Management**: Full CRUD operations for products (Admin only)
- **Inventory Tracking**: Real-time stock monitoring with low stock alerts
- **Purchase Transactions**: Complete purchase workflow with transaction logging
- **User Authentication**: Session-based authentication with password hashing
- **Role-Based Access Control**: Admin and User roles with different permissions
- **RESTful API**: Complete API with JWT authentication
- **Pagination & Sorting**: Product list with pagination and multiple sort options
- **Server & Client Validation**: Comprehensive validation on both sides

## Requirements

- PHP 8.1 or higher
- MySQL 5.7 or higher
- Composer

## Installation

1. Clone the repository
2. Install dependencies:
   ```bash
   composer install
   ```

3. Create the database:
   ```bash
   mysql -u root -p < database/schema.sql
   ```

4. Configure the database connection in `config/database.php`

5. Start the development server:
   ```bash
   php -S localhost:8000 -t public
   ```

## Project Structure

```
├── config/
│   ├── app.php           # Application configuration
│   └── database.php      # Database configuration
├── database/
│   └── schema.sql        # Database schema and seed data
├── public/
│   ├── assets/
│   │   ├── css/
│   │   └── js/
│   │       └── validation.js
│   └── index.php         # Application entry point
├── src/
│   ├── Api/
│   │   ├── AuthApiController.php
│   │   └── ProductApiController.php
│   ├── Controllers/
│   │   ├── AdminController.php
│   │   ├── AuthController.php
│   │   └── ProductsController.php
│   ├── Core/
│   │   ├── Auth.php
│   │   ├── Controller.php
│   │   ├── Database.php
│   │   ├── Model.php
│   │   ├── Route.php
│   │   ├── Router.php
│   │   └── Validator.php
│   ├── Models/
│   │   ├── Product.php
│   │   ├── Transaction.php
│   │   └── User.php
│   ├── Services/
│   │   └── JwtService.php
│   └── Views/
│       ├── auth/
│       │   ├── login.php
│       │   └── register.php
│       ├── layouts/
│       │   └── main.php
│       └── products/
│           ├── create.php
│           ├── edit.php
│           ├── index.php
│           ├── purchase.php
│           ├── search.php
│           └── show.php
├── tests/
│   ├── Feature/
│   │   └── PurchaseTest.php
│   ├── Unit/
│   │   ├── ProductsControllerTest.php
│   │   └── ValidatorTest.php
│   ├── bootstrap.php
│   └── TestCase.php
├── composer.json
├── phpunit.xml
└── README.md
```

## Database Schema

### Products Table
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| name | VARCHAR(100) | Product name |
| price | DECIMAL(10,2) | Product price |
| quantity_available | INT | Stock quantity |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Update timestamp |

### Users Table
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| username | VARCHAR(50) | Unique username |
| email | VARCHAR(100) | Unique email |
| password | VARCHAR(255) | Hashed password |
| role | ENUM | 'admin' or 'user' |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Update timestamp |

### Transactions Table
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| user_id | INT | Foreign key to users |
| product_id | INT | Foreign key to products |
| quantity | INT | Quantity purchased |
| total_price | DECIMAL(10,2) | Total amount |
| transaction_date | TIMESTAMP | Transaction timestamp |

## Routes

### Web Routes

| Method | Path | Description | Access |
|--------|------|-------------|--------|
| GET | / | Redirect to products | Auth |
| GET | /login | Login form | Guest |
| POST | /login | Process login | Guest |
| GET | /register | Registration form | Guest |
| POST | /register | Process registration | Guest |
| GET | /logout | Logout user | Auth |
| GET | /products | List products | Auth |
| GET | /products/{id} | View product | Auth |
| GET | /products/create | Create form | Admin |
| POST | /products | Create product | Admin |
| GET | /products/{id}/edit | Edit form | Admin |
| POST | /products/{id} | Update product | Admin |
| POST | /products/{id}/delete | Delete product | Admin |
| GET | /products/{id}/purchase | Purchase form | Auth |
| POST | /products/{id}/purchase | Process purchase | Auth |
| GET | /products/search | Search products | Auth |
| GET | /admin | Admin dashboard | Admin |
| GET | /admin/transactions | List transactions | Admin |
| GET | /admin/users | List users | Admin |

### API Routes

| Method | Path | Description | Access |
|--------|------|-------------|--------|
| POST | /api/auth/login | Get JWT token | Public |
| POST | /api/auth/register | Register user | Public |
| GET | /api/auth/me | Get current user | JWT Auth |
| POST | /api/auth/refresh | Refresh token | JWT Auth |
| GET | /api/products | List products | Public |
| GET | /api/products/{id} | Get product | Public |
| POST | /api/products | Create product | Admin |
| PUT | /api/products/{id} | Update product | Admin |
| DELETE | /api/products/{id} | Delete product | Admin |
| POST | /api/products/{id}/purchase | Purchase product | JWT Auth |

## Default Users

| Username | Password | Role |
|----------|----------|------|
| admin | admin123 | admin |
| user | user123 | user |

## Running Tests

```bash
# Run all tests
composer test

# Run with PHPUnit directly
./vendor/bin/phpunit

# Run specific test file
./vendor/bin/phpunit tests/Unit/ProductsControllerTest.php
```

## API Usage Examples

### Login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'
```

### Get Products
```bash
curl http://localhost:8000/api/products
```

### Create Product (Admin)
```bash
curl -X POST http://localhost:8000/api/products \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{"name":"Soda","price":2.50,"quantity_available":100}'
```

### Purchase Product
```bash
curl -X POST http://localhost:8000/api/products/1/purchase \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{"quantity":2}'
```
