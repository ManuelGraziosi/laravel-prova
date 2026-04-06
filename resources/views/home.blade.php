<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>laravel-primi-passi</title>
</head>

<body>
    <header>
        <ul>
            <li><a href="{{ route('list') }}">List</a></li>
            <li><a href="{{ route('about-us') }}">About Us</a></li>
        </ul>
    </header>
    <div class="container">
        <h1>Welcome Laravel</h1>
        <div>
            <p>Autore: {{$name}}</p>
            <p>Dati: {{$data}}</p>
        </div>
    </div>

</body>

</html>