@extends('layouts.app')

@section('title', 'Show Item')

@section('content')

    <header>
        <h1>Show Item</h1>
    </header>

    <div class="text-center">
        <h2>Item ID: {{ $item['id'] }}</h2>
        <p>Quantity: {{ $item['quantity'] }}</p>
        <p>Price: ${{ $item['price'] }}</p>
        <a href="{{ route('item.delete', $item['id']) }}">Delete</a>
        <a href="{{ route('item.list') }}">Back to list</a>
    </div>

@endsection
