<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel App')</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <header class="nav">
        <h2>Portofolio</h2>
        <navbar>
            <a href="/">Home</a>  
            <a href="/about">About</a>
        </navbar>
    </header>

    <main>
        @yield('content') 
    </main>

    <footer>
        
    </footer>

</body>
</html>
