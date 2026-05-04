@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Edit Deal: {{ $deal->title }}</h1>
    <form action="{{ route('deals.update', $deal) }}" method="POST">
        @csrf @method('PUT')
        
        <label>Title</label>
        <input type="text" name="title" value="{{ $deal->title }}" required>
        
        <label>Value</label>
        <input type="number" name="value" value="{{ $deal->value }}">
        
        <label>Stage</label>
        <select name="stage_id" required>
            @foreach($stages as $stage)
                <option value="{{ $stage->id }}" {{ $deal->stage_id == $stage->id ? 'selected' : '' }}>
                    {{ $stage->name }}
                </option>
            @endforeach
        </select>
        
        <button type="submit">Update Deal</button>
    </form>
</div>
@endsection