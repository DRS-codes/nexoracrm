@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Create Deal</h1>
    <form action="{{ route('deals.store') }}" method="POST">
        @csrf
        <!-- Linking deal to a lead -->
        <label>Select Lead:</label>
        <select name="lead_id" required>
            @foreach(\App\Models\Lead::all() as $lead)
                <option value="{{ $lead->id }}">{{ $lead->first_name }} {{ $lead->last_name }}</option>
            @endforeach
        </select>
        
        <input type="text" name="title" placeholder="Deal Title" required>
        <input type="number" name="value" placeholder="Deal Value">
        
        <!-- Setting the initial stage -->
        <label>Select Stage:</label>
        <select name="stage_id" required>
            @foreach(\App\Models\PipelineStage::all() as $stage)
                <option value="{{ $stage->id }}">{{ $stage->name }}</option>
            @endforeach
        </select>
        
        <button type="submit">Create Deal</button>
    </form>
</div>
@endsection