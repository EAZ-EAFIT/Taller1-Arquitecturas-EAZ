@extends('layouts.app')
@section('title', 'Pilot class insertion')
@section('content')
    <header>
        <h1>Insert a new pilot</h1>
    </header>
    <div>
        Now you will create the pilot
        <form action="{{ route('pilot.save') }}" method="POST">
            @csrf
            <input type="text" class="form-control mb-2" placeholder="Enter Name" name="name"
                value="{{ old('name') }}" />
            <select class="form-control mb-2" name="origin">
                <option value="LA">LA</option>
                <option value="Tokyo">Tokyo</option>
            </select>
            <input type="number" class="form-control mb-2" placeholder="Enter Nitro" name="nitro"
                value="{{ old('nitro') }}" />
            <button type="submit" class="btn btn-primary">Create item</button>
        </form>
    </div>
@endsection
