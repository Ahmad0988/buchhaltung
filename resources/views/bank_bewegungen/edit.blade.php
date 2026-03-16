@extends('layouts.app')

@section('content')
    <h1>Manuelle Bankbewegung bearbeiten</h1>

    @if ($errors->any())
        <div class="fehler">
            <ul>
                @foreach ($errors->all() as $fehler)
                    <li>{{ $fehler }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('bank-bewegungen.update', $bewegung) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="datum">Datum</label>
            <input type="date" name="datum" id="datum" value="{{ old('datum', $bewegung->datum?->format('Y-m-d')) }}" required>
        </div>

        <div>
            <label for="typ">Typ</label>
            <select name="typ" id="typ" required>
                <option value="eingang" @selected(old('typ', $bewegung->typ) === 'eingang')>Eingang</option>
                <option value="ausgang" @selected(old('typ', $bewegung->typ) === 'ausgang')>Ausgang</option>
            </select>
        </div>

        <div>
            <label for="kategorie">Kategorie</label>
            <input type="text" name="kategorie" id="kategorie" value="{{ old('kategorie', $bewegung->kategorie) }}" required>
        </div>

        <div>
            <label for="betrag">Betrag</label>
            <input type="number" step="0.01" min="0.01" name="betrag" id="betrag" value="{{ old('betrag', $bewegung->betrag) }}" required>
        </div>

        <div>
            <label for="beschreibung">Beschreibung</label>
            <textarea name="beschreibung" id="beschreibung">{{ old('beschreibung', $bewegung->beschreibung) }}</textarea>
        </div>

        <button type="submit">Aktualisieren</button>
    </form>

    <p><a href="{{ route('bank-bewegungen.index') }}">Zurück zum Bankbuch</a></p>
@endsection