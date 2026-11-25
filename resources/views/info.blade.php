<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookshelf</title>
</head>
<body>
    <p>Anno corrente: {{ date('Y') }}</p>
    <p><a href="{{ route('libro') }}">Libro del Giorno</a></p>
</body>
</html>
