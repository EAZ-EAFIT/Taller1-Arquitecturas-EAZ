@extends('layouts.app')
@section('title', 'Pilot List')
@section('content')
    <header>
        <h1>Pilot List</h1>
    </header>
    <div>
        @if (count($viewData['pilots']) === 0)
            <p>There are no pilots</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Origin</th>
                        <th>Nitro</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['pilots'] as $pilot)
                        <tr>
                            <td>{{ $pilot->getId() }}</td>

                            @if ($pilot->getOrigin() === 'LA')
                                <td style="color: blue;">{{ $pilot->getName() }}</td>
                            @else
                                <td>{{ $pilot->getName() }}</td>
                            @endif

                            <td>{{ $pilot->getOrigin() }}</td>
                            <td>{{ $pilot->getNitro() }}</td>

                            @if ($pilot->getOrigin() === 'Tokyo')
                                <td>Reto Tokyo</td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
