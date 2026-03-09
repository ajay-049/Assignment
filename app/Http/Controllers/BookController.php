<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;

class BookController extends Controller
{
    /**
     * Get all books with author information.
     */
    public function index(): JsonResponse
    {
        try {
            $books = Book::with('author')->get();

            return response()->json([
                'success' => true,
                'data' => $books,
                'message' => 'Books retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve books',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created book.
     */
    public function store(StoreBookRequest $request): JsonResponse
    {
        try {
            $book = Book::create($request->validated());
            $book->load('author');

            return response()->json([
                'success' => true,
                'data' => $book,
                'message' => 'Book created successfully',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create book',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get a specific book with author information.
     */
    public function show(Book $book): JsonResponse
    {
        try {
            $book->load('author');

            return response()->json([
                'success' => true,
                'data' => $book,
                'message' => 'Book retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve book',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified book.
     */
    public function update(UpdateBookRequest $request, Book $book): JsonResponse
    {
        try {
            $book->update($request->validated());
            $book->load('author');

            return response()->json([
                'success' => true,
                'data' => $book,
                'message' => 'Book updated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update book',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete the specified book.
     */
    public function destroy(Book $book): JsonResponse
    {
        try {
            $book->delete();

            return response()->json([
                'success' => true,
                'message' => 'Book deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete book',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
