<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;

class MovieController extends Controller
{
    // GET /api/movies
    public function index(Request $request)
    {
        $query = Movie::with('category');

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Sorting
        if ($request->filled('sort_by')) {
            $query->orderBy(
                $request->sort_by,
                $request->order ?? 'asc'
            );
        }

        $movies = $query->get()->map(function ($movie) {
            return [
                'id' => $movie->id,
                'title' => $movie->title,
                'description' => $movie->description,
                'rating' => $movie->rating,
                'rating_class' => $this->ratingClass($movie->rating),
                'release_year' => $movie->release_year,
                'category' => $movie->category,
                'thumbnail' => $movie->thumbnail
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data film berhasil diambil',
            'data' => $movies
        ]);
    }

    // GET /api/movies/{id}
    public function show($id)
    {
        $movie = Movie::with('category')->find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail film berhasil diambil',
            'data' => $movie
        ]);
    }

    // POST /api/movies
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'rating' => 'required|numeric|min:0|max:10',
            'release_year' => 'required|integer|min:1900|max:2030',
            'category_id' => 'required|exists:movie_category,id',
            'thumbnail' => 'nullable|string'
        ]);

        $movie = Movie::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Film berhasil ditambahkan',
            'data' => $movie
        ], 201);
    }

    // PUT /api/movies/{id}
    public function update(Request $request, $id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'rating' => 'required|numeric|min:0|max:10',
            'release_year' => 'required|integer|min:1900|max:2030',
            'category_id' => 'required|exists:movie_category,id',
            'thumbnail' => 'nullable|string'
        ]);

        $movie->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Film berhasil diperbarui',
            'data' => $movie
        ]);
    }

    // DELETE /api/movies/{id}
    public function destroy($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $movie->delete();

        return response()->json([
            'success' => true,
            'message' => 'Film berhasil dihapus',
            'data' => null
        ]);
    }

    // Helper rating classification
    private function ratingClass($rating)
    {
        if ($rating >= 8.5) {
            return 'Top Rated';
        } elseif ($rating >= 7.0) {
            return 'Popular';
        }
        return 'Regular';
    }
}
