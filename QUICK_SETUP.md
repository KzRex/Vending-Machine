# Quick Setup Guide

## Prerequisites
- PHP 8.1 or higher
- MySQL 5.7 or higher
- Composer

## Installation Steps

### 1. Clone and Install Dependencies
```bash
git clone <repository>
cd vending-machine
composer install
```

### 2. Database Setup
```bash
# Create database and tables
mysql -u root -p < database/schema.sql
```

### 3. Configuration
Edit `config/database.php`:
```php
return [
    'host' => 'localhost',
    'dbname' => 'vending_machine',
    'username' => 'your_username',
    'password' => 'your_password',
    'charset' => 'utf8mb4',
    // ... other settings
];
```

### 4. Start Development Server
```bash
php -S localhost:8000 -t public
```

## Default Users
| Username | Password | Role | Access |
|----------|----------|------|--------|
| admin | admin123 | Admin | Full system access |
| user | user123 | User | Purchase only |
| kzadmin | kzadmin | Admin | Full system access |

## Testing
```bash
# Run all tests
composer test

# Run specific test file
./vendor/bin/phpunit tests/Unit/ProductsControllerTest.php
```

## API Testing Examples

### Get JWT Token
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'
```

### List Products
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

## Web Interface Access
1. Open browser to `http://localhost:8000`
2. Login with admin/user credentials
3. Navigate using the interface

## Key Features Demonstrated
- ✅ Complete CRUD operations for products
- ✅ User authentication with sessions
- ✅ Role-based access control
- ✅ Purchase transactions with inventory management
- ✅ RESTful API with JWT authentication
- ✅ Server-side and client-side validation
- ✅ Pagination and sorting
- ✅ Unit testing with mocking
- ✅ Professional MVC architecture

## Troubleshooting

### Database Connection Issues
1. Verify MySQL is running
2. Check credentials in `config/database.php`
3. Ensure database exists: `vending_machine`

### Permission Issues
- Admin features require `admin` role
- Purchase requires authenticated user
- API endpoints require valid JWT token

### Testing Issues
- Ensure PHPUnit is installed: `composer require --dev phpunit/phpunit`
- Check database connection in tests

## Security Notes
- Change default passwords in production
- Use environment variables for sensitive data
- Implement HTTPS in production
- Regular security updates

## Support
- Review `SYSTEM_DOCUMENTATION.md` for detailed architecture
- Check `README.md` for feature overview
- Examine code comments for implementation details