@extends('layouts.app')

@section('title', 'Main Menu')

@section('content')


<header>
    <h1>Main Menu</h1>
</header>

<div class="text-center">
    Welcome to the application
</div>

<div class="text-center mt-4">
    <a href="{{ route('item.insert') }}" class="btn btn-primary mx-2">Create Item</a>
    <a href="{{ route('item.list') }}" class="btn btn-secondary mx-2">Item List</a>
</div>

@endsection