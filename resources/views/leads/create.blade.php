@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Create Lead</h1>
    <form action="{{ route('leads.store') }}" method="POST">
        @csrf
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name">
        <input type="email" name="email" placeholder="Email">
        <button type="submit">Save</button>
    </form>
</div>
@endsection