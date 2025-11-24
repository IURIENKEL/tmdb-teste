<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Search</title>
</head>
<body>
    <h1>Search Movies</h1>
    <form action="{{ route('movies.search') }}" method="GET">
        <input type="text" name="query" placeholder="Enter movie name" required>
        <button type="submit">Search</button>
    </form>

    @if(isset($movies['results']))
        <ul>
            @foreach($movies['results'] as $movie)
                <li>
                    <a href="{{ route('movies.show', $movie['id']) }}">
                        {{ $movie['title'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <p>No movies found</p>
    @endif
</body>
</html>
