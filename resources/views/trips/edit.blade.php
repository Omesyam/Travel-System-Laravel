<x-app-layout>
    <h1>Редагувати подорож</h1>

    <form method="POST" action="{{ route('trips.update', $trip) }}">
        @csrf
        @method('PUT')

        <input name="title" value="{{ $trip->title }}" required>
        <textarea name="description">{{ $trip->description }}</textarea>
        <input type="date" name="start_date" value="{{ $trip->start_date }}">
        <input type="date" name="end_date" value="{{ $trip->end_date }}">

        <button type="submit">Зберегти</button>
    </form>
</x-app-layout>