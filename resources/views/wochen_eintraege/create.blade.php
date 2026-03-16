@extends('layouts.app')

@section('content')
    <h1>Wocheneintrag anlegen</h1>

    @if ($errors->any())
        <div class="fehler">
            <ul>
                @foreach ($errors->all() as $fehler)
                    <li>{{ $fehler }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('wochen-eintraege.store') }}" method="POST">
        @csrf

        <div>
            <label for="fahrer_id">Fahrer</label>
            <select name="fahrer_id" id="fahrer_id" required>
                <option value="">Bitte wählen</option>
                @foreach($fahrer as $eintrag)
                    <option value="{{ $eintrag->id }}" @selected(old('fahrer_id') == $eintrag->id)>
                        {{ $eintrag->vorname }} {{ $eintrag->nachname }} ({{ $eintrag->fahrer_uuid }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="wochenbeginn">Wochenbeginn</label>
            <input type="date" name="wochenbeginn" id="wochenbeginn" value="{{ old('wochenbeginn') }}" required>
        </div>

        <div>
            <label for="wochenende">Wochenende</label>
            <input type="date" name="wochenende" id="wochenende" value="{{ old('wochenende') }}" required>
        </div>

        <div>
            <label for="umsatz">Umsatz</label>
            <input type="number" step="0.01" min="0" name="umsatz" id="umsatz" value="{{ old('umsatz', 0) }}" required>
        </div>

        <div>
            <label for="trinkgeld">Trinkgeld</label>
            <input type="number" step="0.01" min="0" name="trinkgeld" id="trinkgeld" value="{{ old('trinkgeld', 0) }}" required>
        </div>

        <div>
            <label for="diesel_karte">Diesel mit Karte</label>
            <input type="number" step="0.01" min="0" name="diesel_karte" id="diesel_karte" value="{{ old('diesel_karte', 0) }}">
        </div>

        <div>
            <label for="diesel_bar">Diesel bar</label>
            <input type="number" step="0.01" min="0" name="diesel_bar" id="diesel_bar" value="{{ old('diesel_bar', 0) }}">
        </div>

        <div>
            <label for="bank_ueberweisung">Banküberweisung</label>
            <input type="number" step="0.01" min="0" name="bank_ueberweisung" id="bank_ueberweisung" value="{{ old('bank_ueberweisung', 0) }}">
        </div>

        <div>
            <label for="bar_eingenommen">Bar eingenommen</label>
            <input type="number" step="0.01" min="0" name="bar_eingenommen" id="bar_eingenommen" value="{{ old('bar_eingenommen', 0) }}">
        </div>

        <div>
            <label for="notizen">Notizen</label>
            <textarea name="notizen" id="notizen">{{ old('notizen') }}</textarea>
        </div>

        <button type="submit">Speichern</button>
    </form>
@endsection