@extends('layouts.app')
@section('content')
<h1>Activities</h1>
<a href="{{ route('activities.create') }}">New Activity</a>
<table>
    @foreach($activities as $activity)
    <tr>
        <td>{{ $activity->subject }}</td>
        <td>
            <a href="{{ route('activities.edit', $activity) }}">Edit</a>
            
        </td>
        <td><form action="{{ route('activities.destroy', $activity) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit">Delete</button>
            </form></td>
    </tr>
    @endforeach
</table>
@endsection