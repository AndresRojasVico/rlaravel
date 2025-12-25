<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeliculaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\FrutaController;
use App\Http\Middleware\TestYear;

Route::get('/', function () {
    return view('welcome');
});


//rutas de furutas

//rutas agurpadas 



//Route::get('/frutas', [FrutaController::class, 'index'])->name('frutas.index');

Route::group(['prefix' => 'frutas'], function () {
    Route::get('/', [FrutaController::class, 'index'])->name('frutas.index');
    Route::get('/create', [FrutaController::class, 'create'])->name('frutas.create');
    Route::get('/detail/{id}', [FrutaController::class, 'detail'])->name('frutas.detail');
    Route::post('/save', [FrutaController::class, 'save'])->name('SaveFruta'); // 
    Route::get('/delete/{id}', [FrutaController::class, 'delete'])->name('fruta.delete');
    // Otras rutas relacionadas con frutas pueden ir aquí
});

Route::get('/peliculas/{pagina?}', [PeliculaController::class, 'index'])->name('peliculas.index');
Route::get('/pelicula/detalle/{year?}', [PeliculaController::class, 'detalle'])->name('detalle.pelicula')->middleware(TestYear::class);

Route::get('/error', [PeliculaController::class, 'error'])->name('error');
Route::get('/error/{id}', [PeliculaController::class, 'error'])->name('error');


Route::get('/redirigir', [PeliculaController::class, 'redirigir'])->name('peliculas.redirigir');

Route::resource('/usuario',  UsuarioController::class);
Route::get('/pelicula/formulario', [PeliculaController::class, 'formulario'])->name('peliculas.formulario');
Route::post('/pelicula/recibirFormulario', [PeliculaController::class, 'recibirFormulario'])->name('recibirFormulario');

/*
Route::get('/mostrar-fecha', function () {
    $titulo = 'Estoy mostrando la fecha';
    return view('mostrar-fechas', array(
        'titulo' => $titulo
    ));
});


Route::get('/pelicula/{titulo}', function ($titulo) {
    return view('pelicula', array(
        'titulo' => $titulo
    ));
});

Route::get('/pelicula/{titulo}/{year?}', function ($titulo = 'no hay un titulo', $year = 2024) {
    return view('pelicula', array(
        'titulo' => $titulo,
        'year' => $year
    ));
})->where([
    'titulo' => '[a-zA-Z]+',
    'year' => '[0-9]+'
]);


Route::get('/listado-peliculas', function () {
    $titulo = 'Listado de peliculas';
    return view('peliculas.listado', array(
        'titulo' => $titulo
    ));
});

Route::get('/listado-peliculas', function () {
    $titulo = 'Listado de peliculas';
    $listado = ['Batman', 'Spiderman', 'El señor de los anillos', 'Gran Torino'];
    return view('peliculas.listado')
        ->with('titulo', $titulo)
        ->with('listado', $listado);
});

Route::get('/pagina-generica', function () {
    return view('pagina');
});
*/