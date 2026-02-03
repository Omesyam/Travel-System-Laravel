<x-app-layout>
    <h1 class="text-xl font-bold">Бронювання</h1>

    <ul>
        @foreach($bookings as $booking)
            <li>
                {{ $booking->trip->title }} —
                {{ $booking->status }}
                @if(auth()->user()->isAdmin())
                    ({{ $booking->user->email }})
                @endif
            </li>
            <form method="POST" action="{{ route('bookings.destroy', $booking) }}">
            @csrf
            @method('DELETE')
            <button type="submit">❌ {{ __('trips.cancel') }}</button>
            </form>
        @endforeach
    </ul>
</x-app-layout>