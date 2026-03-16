@extends('layouts.app')

@section('content')
    <h1>Manuelle Barkassebewegung anlegen</h1>

    @if ($errors->any())
        <div class="fehler">
            <ul>
                @foreach ($errors->all() as $fehler)
                    <li>{{ $fehler }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('barkasse-bewegungen.store') }}" method="POST">
        @csrf

        <div>
            <label for="datum">Datum</label>
            <input type="date" name="datum" id="datum" value="{{ old('datum') }}" required>
        </div>

        <div>
            <label for="typ">Typ</label>
            <select name="typ" id="typ" required>
                <option value="">Bitte wählen</option>
                <option value="eingang" @selected(old('typ') === 'eingang')>Eingang</option>
                <option value="ausgang" @selected(old('typ') === 'ausgang')>Ausgang</option>
            </select>
        </div>

        <div>
            <label for="kategorie">Kategorie</label>
            <input type="text" name="kategorie" id="kategorie" value="{{ old('kategorie') }}" required>
        </div>

        <div>
            <label for="betrag">Betrag</label>
            <input type="number" step="0.01" min="0.01" name="betrag" id="betrag" value="{{ old('betrag') }}" required>
        </div>

        <div>
            <label for="beschreibung">Beschreibung</label>
            <textarea name="beschreibung" id="beschreibung">{{ old('beschreibung') }}</textarea>
        </div>

        <button type="submit">Speichern</button>
    </form>

    <p>
        <a href="{{ route('barkasse-bewegungen.index') }}">Zurück zur Barkasse</a>
    </p>
@endsection