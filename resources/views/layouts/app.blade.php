<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Películas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">

    <nav class="bg-blue-900 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('peliculas.index') }}" class="text-2xl font-bold">🎬 Mi Catálogo</a>
            <div class="space-x-4">
                <a href="{{ route('peliculas.index') }}" class="hover:text-blue-300">Todas</a>
                <a href="{{ route('peliculas.index', ['genero' => 'Acción']) }}" class="hover:text-blue-300">Acción</a>
                <a href="{{ route('peliculas.index', ['genero' => 'Ciencia Ficción']) }}" class="hover:text-blue-300">Ciencia Ficción</a>
                <a href="{{ route('peliculas.create') }}" class="bg-green-600 px-3 py-1 rounded hover:bg-green-500">+ Agregar</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-4 flex-grow mt-6">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white text-center p-4 mt-auto">
        <p>Desarrollado con Laravel - Universidad Adventista de Chile</p>
    </footer>

</body>
</html>