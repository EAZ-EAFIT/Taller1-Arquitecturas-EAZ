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
        <a href="{{ route('pilot.insert') }}" class="btn btn-primary mx-2">Register Pilots</a>
        <a href="{{ route('pilot.index') }}" class="btn btn-secondary mx-2">List Pilots</a>
        <a href="{{ route('pilot.statistics') }}" class="btn btn-secondary mx-2">Pilot Statistics</a>
    </div>
@endsection
