@extends('layouts.app')
@section('title', 'Pilot Statistics')
@section('content')
    <header>
        <h1>Pilot Statistics</h1>
    </header>
    <div>
        <p><strong>Total Pilots from LA:</strong> {{ $viewData['countLA'] }}</p>
        <p><strong>Total Pilots from Tokyo:</strong> {{ $viewData['countTokyo'] }}</p>
        <p><strong>Average Nitro:</strong> {{ number_format($viewData['averageNitro'], 2) }}</p>
    </div>
@endsection
