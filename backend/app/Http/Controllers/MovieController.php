<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Movie::select('id', 'title', 'genre', 'duration', 'language', 'subtitles', 'poster', 'banner')
                ->has('showtimes')
                ->get()
        );
    }
    
    /**
     * Store a newly created resource in storage.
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

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')
                ->store('posters', 'public');
        }

        if ($request->hasFile('banner')) {
            $validated['banner'] = $request->file('banner')
                ->store('banners', 'public');
        }

        $movie = Movie::create($validated);

        return response()->json($movie, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        return response()->json($movie);
    }
    // public function show(Movie $movie)
    // {
    //     return response()->json(
    //         $movie->load('showtimes')
    //     );
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'duration'    => 'sometimes|required|integer|min:1',
            'genre'       => 'sometimes|required|string|max:100',
            'language'    => 'sometimes|required|string|max:50',
            'subtitles'   => 'nullable|array',
            'poster'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'banner'      => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        if ($request->hasFile('poster')) {
            // Delete old poster
            if ($movie->poster) {
                Storage::disk('public')->delete($movie->poster);
            }

            $validated['poster'] = $request->file('poster')
                ->store('posters', 'public');
        }

        if ($request->hasFile('banner')) {
            // Delete old banner
            if ($movie->banner) {
                Storage::disk('public')->delete($movie->banner);
            }

            $validated['banner'] = $request->file('banner')
                ->store('banners', 'public');
        }

        $movie->update($validated);

        return response()->json($movie);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie)
    {
        if ($movie->showtimes()->exists()) {
            return response()->json([
                'message' => 'Cannot delete movie with existing showtimes'
            ], 409);
        }

        $movie->delete();

        return response()->json([
            'message' => 'Movie deleted successfully'
        ]);
    }

    public function showtimes(Movie $movie)
    {
        return response()->json(
            $movie->showtimes()->with('hall.cinema')->get()
        );
    }

    public function top10()
    {
        $movies = Movie::select(
                'movies.id',
                'movies.title',
                DB::raw('COUNT(tickets.id) AS tickets_sold')
            )
            ->join('showtimes', 'movies.id', '=', 'showtimes.movie_id')
            ->join('bookings', 'showtimes.id', '=', 'bookings.showtime_id')
            ->join('tickets', 'bookings.id', '=', 'tickets.booking_id')

            ->where('bookings.status', 'confirmed')

            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('showtimes as upcoming_showtimes')
                    ->whereColumn('upcoming_showtimes.movie_id', 'movies.id')
                    ->where('upcoming_showtimes.start_time', '>=', now());
            })

            ->groupBy('movies.id', 'movies.title')

            ->orderByDesc('tickets_sold')
            ->limit(10)
            ->get();

        return response()->json($movies);
    }
}
