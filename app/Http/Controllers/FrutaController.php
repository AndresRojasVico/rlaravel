<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrutaController extends Controller
{
    public function index()
    {
        $frutas = DB::table('frutas')
            ->orderBy('peso', 'desc')
            ->get();
        return view('fruta.fruta', ['frutas' => $frutas]);
    }

    public function create()
    {
        return view('fruta.create');
    }

    public function save(Request $request)
    {
        //validacion   

        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'color' => 'required|string|max:100',
            'peso' => 'required|integer|min:1',
        ]);

        //guardar en la bd
        $nombre = $request->input('nombre');
        $color = $request->input('color');
        $peso = $request->input('peso');

        DB::table('frutas')->insert([
            'nombre' => $nombre,
            'color' => $color,
            'peso' => $peso,
        ]);

        return redirect()->route('frutas.index')->with('status', 'Fruta guardada correctamente');
    }

    public function detail($id)
    {

        $fruta = DB::table('frutas')->where('id', '=', $id)->first();

        return view('fruta.detail', ['fruta' => $fruta]);
    }

    public function delete($id)
    {


        DB::table('frutas')->where('id', '=', $id)->delete();
        return redirect()->route('frutas.index')->with('status', 'Fruta eliminada correctamente');
    }
}
