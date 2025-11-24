<?php

namespace App\Http\Controllers;

use App\Services\TmdbService;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    protected $tmdbService;

    public function __construct(TmdbService $tmdbService)
    {
        $this->tmdbService = $tmdbService;
    }

    // Endpoint para buscar filmes
    public function search(Request $request)
    {
        $query = $request->get('query', 'batman'); // Default search query
        $movies = $this->tmdbService->searchMovies($query);

        return view('movies.index', compact('movies'));
    }

    // Endpoint para exibir detalhes do filme
    public function show($id)
    {
        $movie = $this->tmdbService->getMovieDetails($id);

        return view('movies.show', compact('movie'));
    }
}

