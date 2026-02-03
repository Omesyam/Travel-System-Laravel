<x-app-layout>
    <h1 class="text-xl font-bold">{{ __('trips.my_trips') }}</h1>

    <a href="{{ route('trips.create') }}">➕ Додати подорож</a>

    <ul>
    @foreach($trips as $trip)
    <li style="margin-bottom: 15px">
        <b>{{ $trip->title }}</b> ({{ $trip->start_date }} → {{ $trip->end_date }})<br>
        💰 ${{ $trip->price }} <br>
        🪑 Seats: {{ $trip->seats }}
            @if(!auth()->user()->isAdmin())
    <form method="POST" action="{{ route('bookings.store') }}">
        @csrf
        <input type="hidden" name="trip_id" value="{{ $trip->id }}">
        <button type="submit">{{ __('trips.book') }}</button>
    </form>
@endif
@if(auth()->user()->isAdmin())
    <a href="{{ route('trips.edit', $trip) }}">✏️ Редагувати</a>

    <form method="POST" action="{{ route('trips.destroy', $trip) }}">
        @csrf
        @method('DELETE')
        <button type="submit">🗑 Видалити</button>
    </form>
@endif
        @endforeach
    </ul>
</x-app-layout>