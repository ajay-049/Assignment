# API Documentation

## Base URL
```
http://localhost:8000/api
```

## Response Format

All responses are in JSON format. The standard response structure includes:

```json
{
  "success": true,
  "data": {},
  "message": "Operation successful"
}
```

---

## Authors Endpoints

### 1. List All Authors

**Endpoint:** `GET /api/authors`

**Description:** Retrieve all authors with their book count

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "J.K. Rowling",
      "email": "jk@example.com",
      "biography": "British author",
      "created_at": "2024-01-01T10:00:00.000000Z",
      "updated_at": "2024-01-01T10:00:00.000000Z",
      "books_count": 7
    }
  ],
  "message": "Authors retrieved successfully"
}
```

---

### 2. Create Author

**Endpoint:** `POST /api/authors`

**Description:** Create a new author

**Request Body:**
```json
{
  "name": "J.K. Rowling",
  "email": "jk@example.com",
  "biography": "British author, best known for Harry Potter series"
}
```

**Validation Rules:**
- `name`: Required, string, max 255 characters, must be unique
- `email`: Required, valid email format, must be unique
- `biography`: Optional, string

**Success Response (201):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "J.K. Rowling",
    "email": "jk@example.com",
    "biography": "British author, best known for Harry Potter series",
    "created_at": "2024-01-01T10:00:00.000000Z",
    "updated_at": "2024-01-01T10:00:00.000000Z"
  },
  "message": "Author created successfully"
}
```

**Error Response (422):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "name": ["This author name already exists"],
    "email": ["This email is already registered"]
  }
}
```

---

### 3. Get Author with Books

**Endpoint:** `GET /api/authors/{id}`

**Description:** Retrieve a specific author with their books

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "J.K. Rowling",
    "email": "jk@example.com",
    "biography": "British author",
    "created_at": "2024-01-01T10:00:00.000000Z",
    "updated_at": "2024-01-01T10:00:00.000000Z",
    "books": [
      {
        "id": 1,
        "title": "Harry Potter and the Philosopher's Stone",
        "isbn": "978-0747532699",
        "published_date": "1997-06-26",
        "author_id": 1,
        "created_at": "2024-01-01T10:00:00.000000Z",
        "updated_at": "2024-01-01T10:00:00.000000Z"
      }
    ]
  },
  "message": "Author retrieved successfully"
}
```

---

### 4. Update Author

**Endpoint:** `PUT /api/authors/{id}`

**Description:** Update an existing author

**Request Body:**
```json
{
  "name": "Joanne Rowling",
  "email": "joanne@example.com",
  "biography": "Updated biography"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Joanne Rowling",
    "email": "joanne@example.com",
    "biography": "Updated biography",
    "created_at": "2024-01-01T10:00:00.000000Z",
    "updated_at": "2024-01-01T11:00:00.000000Z"
  },
  "message": "Author updated successfully"
}
```

---

### 5. Delete Author

**Endpoint:** `DELETE /api/authors/{id}`

**Description:** Delete an author (cascades to books)

**Response:**
```json
{
  "success": true,
  "message": "Author deleted successfully"
}
```

---

## Books Endpoints

### 1. List All Books

**Endpoint:** `GET /api/books`

**Description:** Retrieve all books with author information

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Harry Potter and the Philosopher's Stone",
      "description": "The first book in the Harry Potter series",
      "isbn": "978-0747532699",
      "published_date": "1997-06-26",
      "author_id": 1,
      "created_at": "2024-01-01T10:00:00.000000Z",
      "updated_at": "2024-01-01T10:00:00.000000Z",
      "author": {
        "id": 1,
        "name": "J.K. Rowling",
        "email": "jk@example.com",
        "biography": "British author",
        "created_at": "2024-01-01T10:00:00.000000Z",
        "updated_at": "2024-01-01T10:00:00.000000Z"
      }
    }
  ],
  "message": "Books retrieved successfully"
}
```

---

### 2. Create Book

**Endpoint:** `POST /api/books`

**Description:** Create a new book

**Request Body:**
```json
{
  "title": "Harry Potter and the Philosopher's Stone",
  "description": "The first book in the Harry Potter series",
  "isbn": "978-0747532699",
  "published_date": "1997-06-26",
  "author_id": 1
}
```

**Validation Rules:**
- `title`: Required, string, max 255 characters
- `description`: Optional, string
- `isbn`: Required, string, must be unique
- `published_date`: Required, date format (YYYY-MM-DD), cannot be in the future
- `author_id`: Required, must exist in authors table

**Success Response (201):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Harry Potter and the Philosopher's Stone",
    "description": "The first book in the Harry Potter series",
    "isbn": "978-0747532699",
    "published_date": "1997-06-26",
    "author_id": 1,
    "created_at": "2024-01-01T10:00:00.000000Z",
    "updated_at": "2024-01-01T10:00:00.000000Z",
    "author": {
      "id": 1,
      "name": "J.K. Rowling",
      "email": "jk@example.com",
      "biography": "British author",
      "created_at": "2024-01-01T10:00:00.000000Z",
      "updated_at": "2024-01-01T10:00:00.000000Z"
    }
  },
  "message": "Book created successfully"
}
```

**Error Response (422):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "isbn": ["This ISBN already exists"],
    "published_date": ["Published date cannot be in the future"],
    "author_id": ["The selected author does not exist"]
  }
}
```

---

### 3. Get Book Details

**Endpoint:** `GET /api/books/{id}`

**Description:** Retrieve a specific book with author information

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Harry Potter and the Philosopher's Stone",
    "description": "The first book in the Harry Potter series",
    "isbn": "978-0747532699",
    "published_date": "1997-06-26",
    "author_id": 1,
    "created_at": "2024-01-01T10:00:00.000000Z",
    "updated_at": "2024-01-01T10:00:00.000000Z",
    "author": {
      "id": 1,
      "name": "J.K. Rowling",
      "email": "jk@example.com",
      "biography": "British author",
      "created_at": "2024-01-01T10:00:00.000000Z",
      "updated_at": "2024-01-01T10:00:00.000000Z"
    }
  },
  "message": "Book retrieved successfully"
}
```

---

### 4. Update Book

**Endpoint:** `PUT /api/books/{id}`

**Description:** Update an existing book

**Request Body:**
```json
{
  "title": "Harry Potter and the Sorcerer's Stone",
  "description": "Updated description",
  "isbn": "978-0747532699",
  "published_date": "1997-06-26",
  "author_id": 1
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Harry Potter and the Sorcerer's Stone",
    "description": "Updated description",
    "isbn": "978-0747532699",
    "published_date": "1997-06-26",
    "author_id": 1,
    "created_at": "2024-01-01T10:00:00.000000Z",
    "updated_at": "2024-01-01T11:00:00.000000Z",
    "author": {
      "id": 1,
      "name": "J.K. Rowling",
      "email": "jk@example.com",
      "biography": "British author",
      "created_at": "2024-01-01T10:00:00.000000Z",
      "updated_at": "2024-01-01T10:00:00.000000Z"
    }
  },
  "message": "Book updated successfully"
}
```

---

### 5. Delete Book

**Endpoint:** `DELETE /api/books/{id}`

**Description:** Delete a specific book

**Response:**
```json
{
  "success": true,
  "message": "Book deleted successfully"
}
```

---

## Error Handling

The API returns appropriate HTTP status codes:

- **200** - OK (successful GET/PUT request)
- **201** - Created (successful POST request)
- **400** - Bad Request (invalid request format)
- **404** - Not Found (resource doesn't exist)
- **422** - Unprocessable Entity (validation error)
- **500** - Internal Server Error

---

## Example cURL Commands

### Create an Author
```bash
curl -X POST http://localhost:8000/api/authors \
  -H "Content-Type: application/json" \
  -d '{
    "name": "J.K. Rowling",
    "email": "jk@example.com",
    "biography": "British author"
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
    "title": "Harry Potter",
    "isbn": "978-0747532699",
    "published_date": "1997-06-26",
    "author_id": 1
  }'
```

### Update an Author
```bash
curl -X PUT http://localhost:8000/api/authors/1 \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Joanne Rowling",
    "email": "joanne@example.com",
    "biography": "Updated bio"
  }'
```

### Delete a Book
```bash
curl -X DELETE http://localhost:8000/api/books/1
```
