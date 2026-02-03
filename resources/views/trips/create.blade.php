<x-app-layout>
    <h1 class="text-xl font-bold">{{ __('trips.create') }}</h1>

    <form method="POST" action="{{ route('trips.store') }}">
        @csrf

        <div>
            <label>Назва</label>
            <input type="text" name="title" required>
        </div>

        <div>
            <label>Опис</label>
            <textarea name="description"></textarea>
        </div>

        <div>
            <label>Дата початку</label>
            <input type="date" name="start_date" required>
        </div>

        <div>
            <label>Дата завершення</label>
            <input type="date" name="end_date" required>
        </div>

        <button type="submit">Зберегти</button>
    </form>
</x-app-layout>