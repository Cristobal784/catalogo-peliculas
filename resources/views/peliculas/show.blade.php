@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md overflow-hidden mt-10">
        <div class="md:flex">
            <div class="md:shrink-0">
                <img class="h-48 w-full object-cover md:h-full md:w-64" src="https://placehold.co/400x600/1e3a8a/ffffff?text=Poster" alt="Poster de {{ $pelicula['titulo'] }}">
            </div>
            
            <div class="p-8">
                <div class="uppercase tracking-wide text-sm text-blue-600 font-bold mb-1">{{ $pelicula['genero'] }}</div>
                <h1 class="block mt-1 text-3xl leading-tight font-bold text-gray-900">{{ $pelicula['titulo'] }} ({{ $pelicula['año'] }})</h1>
                <p class="mt-2 text-gray-600 font-medium text-lg">Director: {{ $pelicula['director'] }}</p>
                
                <div class="mt-4 flex items-center">
                    <span class="text-yellow-500 font-bold text-2xl mr-2">★</span>
                    <span class="text-gray-800 font-bold text-lg">{{ $pelicula['calificacion'] }} / 10</span>
                </div>
                
                <p class="mt-6 text-gray-700 leading-relaxed text-justify">{{ $pelicula['sinopsis'] }}</p>
                
                <div class="mt-8">
                    <a href="{{ route('peliculas.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded transition duration-300">
                        &larr; Volver al catálogo
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection