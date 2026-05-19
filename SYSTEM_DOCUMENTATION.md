# Vending Machine System Documentation

## System Overview
A robust PHP-based vending machine application implementing a complete e-commerce system with user authentication, product management, purchase transactions, and RESTful API.

## Architecture
- **MVC Pattern**: Model-View-Controller architecture
- **PDO Database**: MySQL with prepared statements
- **Session Authentication**: PHP sessions with password hashing
- **Role-Based Access**: Admin and User roles
- **RESTful API**: JSON-based API with JWT authentication

## Core Components

### 1. Database Schema
```
products (id, name, price, quantity_available, created_at, updated_at)
users (id, username, email, password, role, created_at, updated_at)
transactions (id, user_id, product_id, quantity, total_price, transaction_date)
```

### 2. Authentication Flow
```
User Login → Session Creation → Role Verification → Access Control
```
- **Password Security**: Bcrypt hashing with `password_hash()`
- **Session Management**: PHP native sessions with configurable settings
- **Role Enforcement**: `Auth::requireAdmin()` and `Auth::requireAuth()` guards

### 3. Product Management Flow (Admin)
```
Create → Validate → Store → Update/Delete → Inventory Tracking
```
- **CRUD Operations**: Full Create, Read, Update, Delete functionality
- **Validation**: Server-side (PHP Validator) and client-side (JavaScript)
- **Stock Management**: Real-time quantity tracking with purchase deductions

### 4. Purchase Transaction Flow
```
Product Selection → Quantity Input → Stock Validation → Transaction Processing → Inventory Update
```
- **Transaction Integrity**: Database transactions with rollback on failure
- **Stock Validation**: Real-time availability checking
- **Audit Trail**: Complete transaction logging with timestamps

### 5. API Flow
```
Request → JWT Validation → Role Check → Business Logic → JSON Response
```
- **Authentication**: Bearer token with JWT validation
- **Stateless**: Token-based authentication for API endpoints
- **RESTful Design**: Standard HTTP methods and status codes

## Key Technical Features

### Security Implementation
- **Password Hashing**: Bcrypt algorithm with cost factor 12
- **SQL Injection Prevention**: PDO prepared statements
- **XSS Protection**: `htmlspecialchars()` output encoding
- **CSRF Protection**: Session-based token validation (implied)
- **JWT Security**: HMAC-SHA256 signatures with expiration

### Validation System
- **Server-Side**: `Validator` class with rule-based validation
- **Client-Side**: JavaScript validation with real-time feedback
- **Business Rules**: Positive prices, non-negative quantities, required fields

### Routing System
- **Attribute Routing**: PHP 8 attributes for route definition
- **Dynamic Parameters**: Route pattern matching with parameter extraction
- **Controller Registration**: Automatic route discovery via reflection

### Testing Strategy
- **Unit Tests**: PHPUnit with dependency injection
- **Mocking**: Database and model mocking for isolated testing
- **Test Coverage**: Controller actions, validation, edge cases

## File Structure
```
config/           # Application configuration
database/         # Database schema and seeds
public/           # Web root with assets
src/
├── Api/          # REST API controllers
├── Controllers/  # Web controllers
├── Core/         # Framework components
├── Models/       # Data models
├── Services/     # Business services
└── Views/        # Presentation layer
tests/            # Test suite
```

## API Endpoints Summary

### Public Endpoints
- `POST /api/auth/login` - User authentication
- `POST /api/auth/register` - User registration
- `GET /api/products` - List products (public)

### Protected Endpoints (JWT Required)
- `GET /api/auth/me` - Current user info
- `POST /api/auth/refresh` - Token refresh
- `POST /api/products/{id}/purchase` - Purchase product

### Admin Endpoints (Admin Role Required)
- `POST /api/products` - Create product
- `PUT /api/products/{id}` - Update product
- `DELETE /api/products/{id}` - Delete product

## Web Interface Routes

### Authentication Routes
- `GET/POST /login` - User login
- `GET/POST /register` - User registration
- `GET /logout` - Session termination

### Product Routes (Authenticated)
- `GET /products` - Product listing with pagination
- `GET /products/{id}` - Product details
- `GET /products/{id}/purchase` - Purchase form
- `POST /products/{id}/purchase` - Process purchase

### Admin Routes (Admin Only)
- `GET /products/create` - Create product form
- `POST /products` - Store new product
- `GET /products/{id}/edit` - Edit product form
- `POST /products/{id}` - Update product
- `POST /products/{id}/delete` - Delete product
- `GET /admin` - Admin dashboard
- `GET /admin/transactions` - Transaction reports
- `GET /admin/users` - User management

## Error Handling
- **HTTP Status Codes**: Proper status codes (200, 201, 400, 401, 403, 404, 422, 500)
- **Validation Errors**: Structured error responses with field-specific messages
- **Exception Handling**: Try-catch blocks with appropriate error responses
- **User Feedback**: Flash messages for successful operations and errors

## Performance Considerations
- **Database Indexing**: Proper indexes on frequently queried columns
- **Query Optimization**: Efficient SQL with joins and limits
- **Session Management**: Configurable session handling
- **Caching Strategy**: Ready for implementation with Redis/Memcached

## Deployment Requirements
- **PHP**: 8.1+ with PDO MySQL extension
- **MySQL**: 5.7+ with InnoDB engine
- **Web Server**: Apache/Nginx with mod_rewrite
- **Composer**: Dependency management

## Security Best Practices Implemented
1. **Input Validation**: All user inputs validated before processing
2. **Output Encoding**: HTML special characters encoding
3. **Password Security**: Strong hashing with appropriate cost
4. **Session Security**: Secure session configuration
5. **Database Security**: Prepared statements only
6. **API Security**: JWT tokens with expiration
7. **Access Control**: Role-based authorization at all levels

## Testing Coverage
- **Unit Tests**: Controller methods with mocked dependencies
- **Validation Tests**: Input validation scenarios
- **Edge Cases**: Boundary conditions and error scenarios
- **Integration Ready**: Test structure supports integration testing

## Scalability Considerations
- **Stateless API**: Ready for horizontal scaling
- **Database Design**: Normalized schema with proper indexes
- **Caching Ready**: Architecture supports caching layer
- **Service Separation**: Clear separation of concerns

## Maintenance Features
- **Logging**: Transaction logging for audit trails
- **Error Tracking**: Structured error handling
- **Configuration**: External configuration files
- **Documentation**: Comprehensive code documentation

This system provides a complete, secure, and scalable vending machine solution with professional-grade implementation following industry best practices.