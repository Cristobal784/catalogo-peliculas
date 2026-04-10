<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PeliculaController extends Controller
{
    // Método privado que contiene nuestro array asociativo simulando la base de datos
    private function getPeliculas()
    {
        return [
            1 => ['id' => 1, 'titulo' => 'Interestelar', 'director' => 'Christopher Nolan', 'genero' => 'Ciencia Ficción', 'año' => 2014, 'sinopsis' => 'Un equipo de exploradores viaja a través de un agujero de gusano en el espacio en un intento por garantizar la supervivencia de la humanidad.', 'calificacion' => 8.6],
            2 => ['id' => 2, 'titulo' => 'Oppenheimer', 'director' => 'Christopher Nolan', 'genero' => 'Drama', 'año' => 2023, 'sinopsis' => 'La historia del físico teórico J. Robert Oppenheimer y su papel en el desarrollo de la bomba atómica.', 'calificacion' => 8.4],
            3 => ['id' => 3, 'titulo' => 'Gravedad', 'director' => 'Alfonso Cuarón', 'genero' => 'Ciencia Ficción', 'año' => 2013, 'sinopsis' => 'Dos astronautas luchan por sobrevivir en el espacio después de que su transbordador es destruido por escombros.', 'calificacion' => 7.7],
            4 => ['id' => 4, 'titulo' => 'La Teoría del Todo', 'director' => 'James Marsh', 'genero' => 'Biografía', 'año' => 2014, 'sinopsis' => 'Un vistazo a la relación entre el famoso físico Stephen Hawking y su esposa.', 'calificacion' => 7.7],
            5 => ['id' => 5, 'titulo' => 'Capitán América: El Primer Vengador', 'director' => 'Joe Johnston', 'genero' => 'Acción', 'año' => 2011, 'sinopsis' => 'Steve Rogers, un soldado rechazado, se transforma en el Capitán América después de tomar una dosis de un suero de súper soldado.', 'calificacion' => 6.9],
            6 => ['id' => 6, 'titulo' => 'Spider-Man: Brand New Day', 'director' => 'Dan Slott (Adaptación)', 'genero' => 'Acción', 'año' => 2008, 'sinopsis' => 'Peter Parker se enfrenta a un mundo cambiado y nuevos villanos en Nueva York, marcando un nuevo comienzo para el trepamuros.', 'calificacion' => 8.1],
            7 => ['id' => 7, 'titulo' => 'Avengers: Infinity War', 'director' => 'Anthony y Joe Russo', 'genero' => 'Acción', 'año' => 2018, 'sinopsis' => 'Los Vengadores y sus aliados deben estar dispuestos a sacrificarlo todo en un intento por derrotar al poderoso Thanos.', 'calificacion' => 8.4],
            8 => ['id' => 8, 'titulo' => 'Iron Man', 'director' => 'Jon Favreau', 'genero' => 'Acción', 'año' => 2008, 'sinopsis' => 'Después de ser secuestrado en una cueva, el multimillonario Tony Stark crea una armadura única para combatir el mal.', 'calificacion' => 7.9],
        ];
    }

    public function index(Request $request)
    {
        // Convertimos el array en una Colección de Laravel para facilitar el filtrado
        $peliculas = collect($this->getPeliculas());

        // Filtrado por género
        if ($request->has('genero')) {
            $peliculas = $peliculas->where('genero', $request->query('genero'));
        }

        // Filtrado por año
        if ($request->has('año')) {
            $peliculas = $peliculas->where('año', $request->query('año'));
        }

        return view('peliculas.index', compact('peliculas'));
    }

    public function create()
    {
        return view('peliculas.create');
    }

    public function store(Request $request)
    {
        // Como no hay base de datos, solo simulamos que el guardado fue exitoso y redirigimos
        return redirect()->route('peliculas.index')->with('success', '¡Película agregada simuladamente con éxito!');
    }

    public function show($id)
    {
        $peliculas = $this->getPeliculas();

        // Validación manual: si el ID de la película no existe en el array
        if (!array_key_exists($id, $peliculas)) {
            return redirect()->route('peliculas.index')->with('error', 'La película que buscas no existe en el catálogo.');
        }

        $pelicula = $peliculas[$id];
        return view('peliculas.show', compact('pelicula'));
    }
}