<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    /**
     * Display all movies for admin panel.
     */
    public function index()
    {
        return response()->json(
            Movie::latest()->get()
        );
    }

    /**
     * Store a newly created movie.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'director'    => 'required|string|max:255',
            'cast'        => 'nullable|array',
            'description' => 'required|string',
            'duration'    => 'required|integer|min:1',
            'genre'       => 'required|string|max:100',
            'language'    => 'required|string|max:50',
            'subtitles'   => 'nullable|array',

            'poster'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'banner'      => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        // Upload poster
        if ($request->hasFile('poster')) {

            $validated['poster'] = $request
                ->file('poster')
                ->store('posters', 'public');
        }

        // Upload banner
        if ($request->hasFile('banner')) {

            $validated['banner'] = $request
                ->file('banner')
                ->store('banners', 'public');
        }

        $movie = Movie::create($validated);

        return response()->json([
            'message' => 'Movie created successfully',
            'movie' => $movie
        ], 201);
    }

    /**
     * Display the specified movie.
     */
    public function show(Movie $movie)
    {
        return response()->json($movie);
    }

    /**
     * Update the specified movie.
     */
    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title'       => 'sometimes|required|string|max:255',
            'director'    => 'sometimes|required|string|max:255',
            'cast'        => 'nullable|array',
            'description' => 'sometimes|required|string',
            'duration'    => 'sometimes|required|integer|min:1',
            'genre'       => 'sometimes|required|string|max:100',
            'language'    => 'sometimes|required|string|max:50',
            'subtitles'   => 'nullable|array',

            'poster'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'banner'      => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        // Replace poster
        if ($request->hasFile('poster')) {

            if ($movie->poster) {
                Storage::disk('public')->delete($movie->poster);
            }

            $validated['poster'] = $request
                ->file('poster')
                ->store('posters', 'public');
        }

        // Replace banner
        if ($request->hasFile('banner')) {

            if ($movie->banner) {
                Storage::disk('public')->delete($movie->banner);
            }

            $validated['banner'] = $request
                ->file('banner')
                ->store('banners', 'public');
        }

        $movie->update($validated);

        return response()->json([
            'message' => 'Movie updated successfully',
            'movie' => $movie
        ]);
    }

    /**
     * Remove the specified movie.
     */
    public function destroy(Movie $movie)
    {
        if ($movie->showtimes()->exists()) {

            return response()->json([
                'message' => 'Cannot delete movie with existing showtimes'
            ], 409);
        }

        // Delete images
        if ($movie->poster) {
            Storage::disk('public')->delete($movie->poster);
        }

        if ($movie->banner) {
            Storage::disk('public')->delete($movie->banner);
        }

        $movie->delete();

        return response()->json([
            'message' => 'Movie deleted successfully'
        ]);
    }
}