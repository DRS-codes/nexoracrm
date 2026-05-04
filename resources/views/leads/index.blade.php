@extends('layouts.app')

@section('content')
<div class="container">

    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Leads</h1>
        <a href="{{ route('leads.create') }}">+ New Lead</a>
    </div>

    @if(session('success'))
        <div style="color: green; margin: 10px 0;">
            {{ session('success') }}
        </div>
    @endif

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th> {{-- optional if exists --}}
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leads as $lead)
                <tr>
                    <td>{{ $lead->first_name }} {{ $lead->last_name }}</td>
                    <td>{{ $lead->email ?? '-' }}</td>

                    <td style="display:flex; gap:10px;">

                        {{-- <a href="{{ route('leads.show', $lead) }}">View</a> --}}

                        <a href="{{ route('leads.update', $lead) }}">Edit</a>

                        <form action="{{ route('leads.destroy', $lead) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this lead?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit" style="color:red;">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align:center;">
                        No leads found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection