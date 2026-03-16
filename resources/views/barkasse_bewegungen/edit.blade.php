@extends('layouts.app')

@section('content')
    <h1>Barkassebewegung bearbeiten</h1>

    @if ($errors->any())
        <div class="fehler">
            <ul>
                @foreach ($errors->all() as $fehler)
                    <li>{{ $fehler }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('barkasse-bewegungen.update', $bewegung) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 12px;">
            <label for="datum"><strong>Datum</strong></label>
            <input
                type="date"
                name="datum"
                id="datum"
                value="{{ old('datum', $bewegung->datum?->format('Y-m-d')) }}"
                required
            >
        </div>

        <div style="margin-bottom: 12px;">
            <label for="beleg_nr"><strong>Beleg Nr.</strong></label>
            <input
                type="text"
                name="beleg_nr"
                id="beleg_nr"
                value="{{ old('beleg_nr', $bewegung->beleg_nr) }}"
            >
        </div>

        <div style="margin-bottom: 12px;">
            <label for="typ"><strong>Typ</strong></label>
            <select name="typ" id="typ" required>
                <option value="eingang" @selected(old('typ', $bewegung->typ) === 'eingang')>Eingang</option>
                <option value="ausgang" @selected(old('typ', $bewegung->typ) === 'ausgang')>Ausgang</option>
            </select>
        </div>

        <div style="margin-bottom: 12px;">
            <label for="kategorie"><strong>Kategorie</strong></label>
            <input
                type="text"
                name="kategorie"
                id="kategorie"
                value="{{ old('kategorie', $bewegung->kategorie) }}"
                required
            >
        </div>

        <div style="margin-bottom: 12px;">
            <label for="betrag"><strong>Betrag</strong></label>
            <input
                type="number"
                step="0.01"
                min="0.01"
                name="betrag"
                id="betrag"
                value="{{ old('betrag', $bewegung->betrag) }}"
                required
            >
        </div>

        <div style="margin-bottom: 12px;">
            <label for="beschreibung"><strong>Beschreibung</strong></label>
            <textarea name="beschreibung" id="beschreibung" rows="4">{{ old('beschreibung', $bewegung->beschreibung) }}</textarea>
        </div>

        <button type="submit">Aktualisieren</button>
    </form>

    <p style="margin-top: 16px;">
        <a href="{{ route('kassenbuch.index') }}">Zurück zum Kassenbuch</a>
        <a href="{{ route('barkasse-bewegungen.index') }}">Zurück zur Barkasse</a>
    </p>
@endsection