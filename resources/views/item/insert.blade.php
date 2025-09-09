@extends('layouts.app')

@section('title', 'Item class insertion')

@section('content')


    <header>
        <h1>Insert a new item</h1>
    </header>

    <div>
        Now you will create the item

        <form action="{{ route('item.save') }}" method="POST">
            @csrf
            <input type="number" class="form-control mb-2" placeholder="Enter Quantity" name="quantity"
                value="{{ old('quantity') }}" />
            <input type="number" class="form-control mb-2" placeholder="Enter Price" name="price"
                value="{{ old('price') }}" />
            <button type="submit" class="btn btn-primary">Create item</button>
        </form>
    </div>

@endsection
