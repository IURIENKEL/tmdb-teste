<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $movie['title'] }}</title>
</head>
<body>
    <h1>{{ $movie['title'] }}</h1>
    <p>{{ $movie['overview'] }}</p>
    <p><strong>Release Date:</strong> {{ $movie['release_date'] }}</p>
    <p><strong>Rating:</strong> {{ $movie['vote_average'] }}</p>
    <a href="{{ route('movies.search') }}">Back to Search</a>
</body>
</html>
