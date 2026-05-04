@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Deals Pipeline</h1>
    <a href="{{ route('deals.create') }}">Create Deal</a>
    <div class="kanban-board" style="display: flex;">
        @foreach($stages as $stage)
        <div class="stage" style="border:1px solid #ccc; padding:10px; margin:5px;">
            <h3>{{ $stage->name }}</h3>
            @foreach($stage->deals as $deal)
            <div class="deal-card" style="background:#f4f4f4; padding:5px; margin-bottom:5px;">
                {{ $deal->title }} - ${{ $deal->value }}
            </div>
            @endforeach
        </div>
        @endforeach
    </div>
</div>
@endsection