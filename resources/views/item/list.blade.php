@extends('layouts.app')

@section('title', 'Item List')

@section('content')


    <header>
        <h1>Item List</h1>
    </header>

    <div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td><a href="{{ route('item.show', $item['id']) }}">{{ $item['id'] }}</a></td>
                        <td>{{ $item['quantity'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>


@endsection
