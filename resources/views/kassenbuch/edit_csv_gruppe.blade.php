@extends('layouts.app')

@section('content')
    <h1>CSV-Sammelgruppe bearbeiten</h1>

    @if ($errors->any())
        <div class="fehler">
            <ul>
                @foreach ($errors->all() as $fehler)
                    <li>{{ $fehler }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <p><strong>Anzahl Bewegungen in dieser Gruppe:</strong> {{ $bewegungen->count() }}</p>
    <p><strong>Typ:</strong> {{ $gruppenTyp }}</p>
    <p><strong>Kategorie:</strong> {{ $gruppenKategorie }}</p>
    <p><strong>Quelle:</strong> {{ $gruppenQuelle }}</p>

    <form action="{{ route('kassenbuch.csv.update') }}" method="POST">
        @csrf
        @method('PUT')

        <input type="hidden" name="gruppen_datum" value="{{ $gruppenDatum }}">
        <input type="hidden" name="gruppen_typ" value="{{ $gruppenTyp }}">
        <input type="hidden" name="gruppen_kategorie" value="{{ $gruppenKategorie }}">
        <input type="hidden" name="gruppen_quelle" value="{{ $gruppenQuelle }}">

        <div style="margin-bottom: 14px;">
            <label for="datum"><strong>Neues Datum</strong></label>
            <input
                type="date"
                name="datum"
                id="datum"
                value="{{ old('datum', $aktuellesDatum) }}"
                required
            >
        </div>

        <div style="margin-bottom: 14px;">
            <label for="beleg_nr"><strong>Beleg Nr.</strong></label>
            <input
                type="text"
                name="beleg_nr"
                id="beleg_nr"
                value="{{ old('beleg_nr', $aktuellesBelegNr) }}"
            >
        </div>

        <button type="submit">Sammelgruppe aktualisieren</button>
    </form>

    <hr style="margin: 24px 0;">

    <h2>Enthaltene Bewegungen</h2>

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Datum</th>
                    <th>Beleg Nr.</th>
                    <th>Kategorie</th>
                    <th>Betrag</th>
                    <th>Beschreibung</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bewegungen as $bewegung)
                    <tr>
                        <td>{{ $bewegung->id }}</td>
                        <td>{{ $bewegung->datum?->format('d.m.Y') ?? '-' }}</td>
                        <td>{{ $bewegung->beleg_nr ?: '-' }}</td>
                        <td>{{ $bewegung->kategorie }}</td>
                        <td>{{ number_format($bewegung->betrag, 2, ',', '.') }} €</td>
                        <td>{{ $bewegung->beschreibung ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p style="margin-top: 20px;">
        <a href="{{ route('kassenbuch.index') }}">Zurück zum Kassenbuch</a>
    </p>
@endsection