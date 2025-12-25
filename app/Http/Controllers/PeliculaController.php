<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PeliculaController extends Controller
{
    public function index($pagina = null)
    {
        $titulo = 'Listado de mis peliculas';
        return view('pelicula.index', array(
            'titulo' => $titulo,
            'pagina' => $pagina,
        ));
    }

    public function detalle($year = null)
    {
        return view('pelicula.detalle', array(
            'year' => $year
        ));
    }

    public function redirigir()
    {
        return redirect()->route('detalle.pelicula');
    }

    public function error($id)
    {

        return view('pelicula.error', array(
            'id' => $id
        ));
    }


    public function formulario()
    {
        return view('pelicula.formulario');
    }

    public function recibirFormulario(Request $request)
    {
        $nombre = $request->input('nombre');
        $email = $request->input('email');

        return "Nombre: " . $nombre . " - Email: " . $email;
    }
}
