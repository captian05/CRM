@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Custom Fields</h4>

    <form method="POST">
        @csrf
        <input name="field_name" class="form-control mb-2" placeholder="Field Name">
        
        <select name="field_type" class="form-control mb-2">
            <option value="text">Text</option>
            <option value="date">Date</option>
            <option value="number">Number</option>
        </select>

        <button class="btn btn-primary">Add Field</button>
    </form>

    <hr>

    <ul>
        @foreach($fields as $f)
            <li>{{ $f->field_name }} ({{ $f->field_type }})</li>
        @endforeach
    </ul>
</div>
@endsection
