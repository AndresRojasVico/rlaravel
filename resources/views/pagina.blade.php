@extends('layouts.master')

@section('title', 'Master en php')

<!--para heredar y añadirle texo al contenido  -->
@section('header')
@parent
<h2>hola</h2>
@stop

@section('content')

<h3>CONTENIDO DE LA PAGINA ESPECIFICA</h3>
@stop