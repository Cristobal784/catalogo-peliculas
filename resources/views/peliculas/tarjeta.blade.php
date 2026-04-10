<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
    <img src="https://via.placeholder.com/400x250/1e3a8a/ffffff?text={{ urlencode($pelicula['titulo']) }}" alt="Poster de {{ $pelicula['titulo'] }}" class="w-full h-48 object-cover">
    
    <div class="p-4">
        <h2 class="text-xl font-bold mb-1">{{ $pelicula['titulo'] }}</h2>
        <p class="text-gray-600 mb-2">Director: {{ $pelicula['director'] }}</p>
        
        <div class="flex justify-between items-center mt-4">
            <span class="bg-gray-200 text-gray-800 text-xs px-2 py-1 rounded font-bold">{{ $pelicula['genero'] }}</span>
            <a href="{{ route('peliculas.show', $pelicula['id']) }}" class="text-blue-600 hover:text-blue-800 font-semibold">Ver detalle &rarr;</a>
        </div>
    </div>
</div>