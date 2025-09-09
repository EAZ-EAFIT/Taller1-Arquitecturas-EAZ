@extends('layouts.app')

@section('title', 'Succesful insertion')

@section('content')


    <header>
        <h1>Successful insertion</h1>
    </header>

    <div>
        Element created successfully.
        <a href="{{ route('item.list') }}" class="btn btn-primary">Back to list</a>
    </div>

@endsection
