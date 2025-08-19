@extends('layouts.app')

@section('title', 'Inserción de clase ítem')

@section('content')


<header>
    <h1>Inserte un nuevo ítem</h1>
</header>

<div class="text-center">
    Ahora crearas el item

    <form action="{{ route('item.insert') }}" method="POST">
        @csrf
        <input type="number" class="form-control mb-2" placeholder="Ingrese ID" name="id" value="{{ old('id') }}" />
        <input type="number" class="form-control mb-2" placeholder="Ingrese Cantidad" name="quantity" value="{{ old('quantity') }}" />
        <input type="number" class="form-control mb-2" placeholder="Ingrese Precio" name="price" value="{{ old('price') }}" />
        <button type="submit" class="btn btn-primary">Crear ítem</button>
    </form>
</div>

@endsection