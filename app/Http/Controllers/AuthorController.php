<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;
use App\Models\Author;
use Illuminate\Http\JsonResponse;

class AuthorController extends Controller
{
    /**
     * Get all authors with their books count.
     */
    public function index(): JsonResponse
    {
        try {
            $authors = Author::withCount('books')->get();

            return response()->json([
                'success' => true,
                'data' => $authors,
                'message' => 'Authors retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve authors',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created author.
     */
    public function store(StoreAuthorRequest $request): JsonResponse
    {
        try {
            $author = Author::create($request->validated());

            return response()->json([
                'success' => true,
                'data' => $author,
                'message' => 'Author created successfully',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create author',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get a specific author with their books.
     */
    public function show(Author $author): JsonResponse
    {
        try {
            $author->load('books');

            return response()->json([
                'success' => true,
                'data' => $author,
                'message' => 'Author retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve author',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified author.
     */
    public function update(UpdateAuthorRequest $request, Author $author): JsonResponse
    {
        try {
            $author->update($request->validated());

            return response()->json([
                'success' => true,
                'data' => $author,
                'message' => 'Author updated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update author',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete the specified author.
     */
    public function destroy(Author $author): JsonResponse
    {
        try {
            $author->delete();

            return response()->json([
                'success' => true,
                'message' => 'Author deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete author',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
