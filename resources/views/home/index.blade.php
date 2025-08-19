@extends('layouts.app')

@section('title', 'Menu Inicial')

@section('content')


<header>
    <h1>Menu Inicial</h1>
</header>

<div class="text-center">
    Bienvenido a la aplicación
</div>

<div class="text-center mt-4">
    <a href="{{ route('item.insert') }}" class="btn btn-primary mx-2">Creación de Objetos</a>
    <a href="{{ route('item.list') }}" class="btn btn-secondary mx-2">Listado de Objetos</a>
</div>

@endsection