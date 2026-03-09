# Quick Start Guide

## 1. Installation (5 minutes)

```bash
# Clone repository
cd /path/to/project

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create SQLite database
touch database/database.sqlite

# Run migrations
php artisan migrate

# Start server
php artisan serve
```

## 2. Access the Application

- **Home Page:** `http://localhost:8000`
- **Authors API:** `http://localhost:8000/api/authors`
- **Books API:** `http://localhost:8000/api/books`

## 3. Quick Testing with cURL

### Create Your First Author (Run one at a time)

```bash
curl -X POST http://localhost:8000/api/authors \
  -H "Content-Type: application/json" \
  -d '{
    "name": "J.K. Rowling",
    "email": "jk@rowling.com",
    "biography": "British author, creator of Harry Potter"
  }'
```

### Get All Authors

```bash
curl http://localhost:8000/api/authors
```

### Create a Book

```bash
curl -X POST http://localhost:8000/api/books \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Harry Potter and the Philosophers Stone",
    "description": "A young wizard begins his magical journey",
    "isbn": "978-0747532699",
    "published_date": "1997-06-26",
    "author_id": 1
  }'
```

### Get All Books

```bash
curl http://localhost:8000/api/books
```

### Get Specific Author with Books

```bash
curl http://localhost:8000/api/authors/1
```

### Update Author

```bash
curl -X PUT http://localhost:8000/api/authors/1 \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Joanne Rowling",
    "email": "joanne@rowling.com",
    "biography": "Updated biography"
  }'
```

### Delete a Book

```bash
curl -X DELETE http://localhost:8000/api/books/1
```

## 4. Project Structure Overview

```
book-author-management/
├── app/
│   ├── Models/
│   │   ├── Author.php          # Author model with relationships
│   │   └── Book.php            # Book model with relationships
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthorController.php   # Author CRUD logic
│   │   │   └── BookController.php     # Book CRUD logic
│   │   └── Requests/
│   │       ├── StoreAuthorRequest.php
│   │       ├── UpdateAuthorRequest.php
│   │       ├── StoreBookRequest.php
│   │       └── UpdateBookRequest.php
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   ├── AuthServiceProvider.php
│   │   ├── EventServiceProvider.php
│   │   └── RouteServiceProvider.php
│
├── database/
│   ├── migrations/
│   │   ├── create_authors_table.php
│   │   └── create_books_table.php
│   └── database.sqlite         # SQLite database file
│
├── routes/
│   ├── api.php                 # API routes
│   └── web.php                 # Web routes
│
├── config/
│   ├── app.php                 # Application configuration
│   └── database.php            # Database configuration
│
├── README.md                   # Main documentation
├── API_DOCUMENTATION.md        # Detailed API documentation
├── composer.json               # Project dependencies
└── .env.example               # Environment template
```

## 5. Database Schema

### Authors Table
- `id`: Primary key
- `name`: Author's name (unique)
- `email`: Author's email (unique)
- `biography`: Optional biography
- `timestamps`: Created and updated timestamps

### Books Table
- `id`: Primary key
- `title`: Book title
- `description`: Optional description
- `isbn`: Unique ISBN
- `published_date`: Publication date
- `author_id`: Foreign key to authors
- `timestamps`: Created and updated timestamps

## 6. Key Features

✅ **CRUD Operations** - Complete Create, Read, Update, Delete operations
✅ **Relationships** - Proper one-to-many relationship setup
✅ **Validation** - Input validation using form requests
✅ **Error Handling** - Comprehensive error handling and responses
✅ **JSON API** - RESTful JSON responses
✅ **Database Flexibility** - Works with SQLite, MySQL, PostgreSQL
✅ **Clean Code** - Well-organized, readable code

## 7. Using MySQL Instead of SQLite

To use MySQL, update `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=book_author_system
DB_USERNAME=root
DB_PASSWORD=your_password
```

Then run migrations:

```bash
php artisan migrate
```

## 8. Stopping the Server

Press `CTRL+C` in the terminal running the Laravel server.

## 9. Next Steps

- Read [API_DOCUMENTATION.md](API_DOCUMENTATION.md) for detailed endpoint documentation
- Test all endpoints using Postman or curl
- Review code structure and clean architecture implementation
