# Catálogo de Películas con Laravel

## Paso 1: Configuración del entorno

A continuación, se presenta una captura de pantalla del proyecto funcionando activamente en el navegador:
![Servidor Activo](capturas/servidor.png)

Y aquí está el árbol de directorios del proyecto mostrando la estructura de carpetas inicial de Laravel:
![Árbol de Directorios](capturas/carpetas.png)

## Paso 2: Definición de rutas y paso de datos

La siguiente es una tabla con todas las rutas definidas, indicando el método HTTP, la URI, el nombre de la ruta y el método del controlador al que apunta:

| Método HTTP | URI | Nombre de la Ruta | Método del Controlador |
| :--- | :--- | :--- | :--- |
| GET | `/` | `peliculas.index` | `index` |
| GET | `/peliculas/crear` | `peliculas.create` | `create` |
| POST | `/peliculas` | `peliculas.store` | `store` |
| GET | `/peliculas/{id}` | `peliculas.show` | `show` |

## Paso 3: Controlador con lógica simulada

**Fragmento de código de filtrado implementado:**
```php
$peliculas = collect($this->getPeliculas());

if ($request->has('genero')) {
    $peliculas = $peliculas->where('genero', $request->query('genero'));
}
```

**Explicación del uso de colecciones en Laravel:**
Las colecciones en Laravel sirven para transformar un arreglo normal de datos en un objeto mucho más poderoso. En el código implementado, al usar el método `->where('genero', ...)`, la colección inspecciona automáticamente todas las películas y nos filtra únicamente las que coinciden con el género solicitado por la URL. Esto hace que la lógica sea mucho más directa y limpia.

## Paso 4: Vistas Blade con herencia de layout y componentes

Para la interfaz gráfica se utilizó el motor de plantillas Blade de Laravel. Se implementó la herencia de layouts mediante un archivo principal `app.blade.php` que contiene la barra de navegación, estilos base y el pie de página. 

**Explicación sobre el uso de la directiva `@include`:**
La directiva `@include` en Blade permite insertar el contenido de una vista dentro de otra. En este proyecto, se utilizó `@include('peliculas.tarjeta', ['pelicula' => $pelicula])` dentro del ciclo `forelse` que recorre el catálogo. Esto nos permitió extraer el código HTML de la tarjeta a un archivo independiente (`tarjeta.blade.php`) y reutilizarlo de forma dinámica por cada película, pasándole los datos específicos de cada una. Esta práctica hace que el código de la vista principal sea mucho más limpio, modular y fácil de mantener.