# Book & Author Management System

A simple Laravel backend for managing Authors and their Books with complete CRUD operations and proper request validation.

## Features

- **Author Management**: Create, read, update, and delete authors
- **Book Management**: Create, read, update, and delete books
- **Author-Book Relationship**: Each book belongs to an author, and each author can have many books
- **Request Validation**: Input validation on all operations
- **RESTful API**: Clean API endpoints following REST conventions

## Requirements

- PHP >= 8.1
- Composer
- Laravel 10.x
- MySQL or SQLite

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd book-author-management
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Create environment file**
   ```bash
   cp .env.example .env
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Configure database** (in `.env`)
   ```
   DB_CONNECTION=sqlite
   # or for MySQL:
   # DB_CONNECTION=mysql
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=book_author_system
   # DB_USERNAME=root
   # DB_PASSWORD=
   ```

6. **Create SQLite database file** (if using SQLite)
   ```bash
   touch database/database.sqlite
   ```

7. **Run migrations**
   ```bash
   php artisan migrate
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

   The application will be available at `http://127.0.0.1:8000`

## Database Schema

### Authors Table
- `id` (Primary Key)
- `name` (String, unique)
- `email` (String, unique)
- `biography` (Text, nullable)
- `created_at` (Timestamp)
- `updated_at` (Timestamp)

### Books Table
- `id` (Primary Key)
- `title` (String)
- `description` (Text, nullable)
- `isbn` (String, unique)
- `published_date` (Date)
- `author_id` (Foreign Key)
- `created_at` (Timestamp)
- `updated_at` (Timestamp)

## API Endpoints

### Author Endpoints
- `GET /api/authors` - List all authors
- `POST /api/authors` - Create a new author
- `GET /api/authors/{id}` - Get author details
- `PUT /api/authors/{id}` - Update author
- `DELETE /api/authors/{id}` - Delete author

### Book Endpoints
- `GET /api/books` - List all books
- `POST /api/books` - Create a new book
- `GET /api/books/{id}` - Get book details
- `PUT /api/books/{id}` - Update book
- `DELETE /api/books/{id}` - Delete book

## Request Examples

### Create Author
```json
POST /api/authors
Content-Type: application/json

{
  "name": "J.K. Rowling",
  "email": "jk@example.com",
  "biography": "British author, best known for Harry Potter series"
}
```

### Create Book
```json
POST /api/books
Content-Type: application/json

{
  "title": "Harry Potter and the Philosopher's Stone",
  "description": "The first book in the Harry Potter series",
  "isbn": "978-0747532699",
  "published_date": "1997-06-26",
  "author_id": 1
}
```

### Update Author
```json
PUT /api/authors/1
Content-Type: application/json

{
  "name": "Joanne Rowling",
  "email": "joanne@example.com",
  "biography": "Updated biography"
}
```

### Update Book
```json
PUT /api/books/1
Content-Type: application/json

{
  "title": "Updated Title",
  "description": "Updated description",
  "isbn": "978-0747532699",
  "published_date": "1997-06-26",
  "author_id": 1
}
```

## Validation Rules

### Author Validation
- `name`: Required, string, max 255 characters, unique
- `email`: Required, email format, unique
- `biography`: Optional, string

### Book Validation
- `title`: Required, string, max 255 characters
- `description`: Optional, string
- `isbn`: Required, string, unique
- `published_date`: Required, date format (YYYY-MM-DD), cannot be in the future
- `author_id`: Required, must exist in authors table

## Project Structure

```
app/
├── Models/
│   ├── Author.php
│   └── Book.php
├── Http/
│   ├── Controllers/
│   │   ├── AuthorController.php
│   │   └── BookController.php
│   └── Requests/
│       ├── StoreAuthorRequest.php
│       ├── UpdateAuthorRequest.php
│       ├── StoreBookRequest.php
│       └── UpdateBookRequest.php
│
database/
├── migrations/
│   ├── create_authors_table.php
│   └── create_books_table.php
│
routes/
└── api.php
```

## Testing the API

You can test the API using Postman, curl, or any HTTP client.

### Example using curl:

```bash
# Create an author
curl -X POST http://127.0.0.1:8000/api/authors \
  -H "Content-Type: application/json" \
  -d '{
    "name": "J.K. Rowling",
    "email": "jk@example.com",
    "biography": "British author"
  }'

# Get all authors
curl http://127.0.0.1:8000/api/authors

# Create a book
curl -X POST http://127.0.0.1:8000/api/books \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Harry Potter",
    "isbn": "978-0747532699",
    "published_date": "1997-06-26",
    "author_id": 1
  }'

# Get all books
curl http://127.0.0.1:8000/api/books
```

## Code Quality

The project follows Laravel best practices:
- Clean, readable code with proper naming conventions
- Proper separation of concerns (models, controllers, requests)
- Form request validation
- Model relationships
- RESTful API design
- Consistent code formatting and documentation

## Setup Time

- Installation and setup: ~5 minutes
- API Testing: ~5 minutes

Total time to get everything running: approximately 10 minutes
