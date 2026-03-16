@extends('layouts.app')

@section('content')
    <h1>Monatsübersicht</h1>

    <form method="GET" action="{{ route('monatsuebersicht.index') }}" style="margin-bottom: 20px;">
        <div style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
            <div>
                <label for="monat">Monat</label>
                <input type="month" name="monat" id="monat" value="{{ $monat }}">
            </div>

            <div>
                <button type="submit">Anzeigen</button>
            </div>

            <div>
                <a href="{{ route('monatsuebersicht.index') }}">Aktuellen Monat</a>
            </div>
        </div>
    </form>

    <p>
        <strong>Zeitraum:</strong>
        {{ $start->format('d.m.Y') }} bis {{ $ende->format('d.m.Y') }}
    </p>

    <hr>

    <h2>Barkasse</h2>
    <p><strong>Anfangssaldo:</strong> {{ number_format($barkasseAnfangssaldo, 2, ',', '.') }} €</p>
    <p><strong>Eingänge im Monat:</strong> {{ number_format($barkasseEingang, 2, ',', '.') }} €</p>
    <p><strong>Ausgänge im Monat:</strong> -{{ number_format($barkasseAusgang, 2, ',', '.') }} €</p>
    <p><strong>Endsaldo:</strong> {{ number_format($barkasseEndsaldo, 2, ',', '.') }} €</p>

    <hr>

    <h2>Bank</h2>
    <p><strong>Anfangssaldo:</strong> {{ number_format($bankAnfangssaldo, 2, ',', '.') }} €</p>
    <p><strong>Eingänge im Monat:</strong> {{ number_format($bankEingang, 2, ',', '.') }} €</p>
    <p><strong>Ausgänge im Monat:</strong> -{{ number_format($bankAusgang, 2, ',', '.') }} €</p>
    <p><strong>Endsaldo:</strong> {{ number_format($bankEndsaldo, 2, ',', '.') }} €</p>

    <hr>

    <h2>Wocheneinträge</h2>
    <p><strong>Anzahl der Wocheneinträge:</strong> {{ $anzahlWocheneintraege }}</p>
    <p><strong>Umsatz gesamt:</strong> {{ number_format($umsatzGesamt, 2, ',', '.') }} €</p>
    <p><strong>Trinkgeld gesamt:</strong> {{ number_format($trinkgeldGesamt, 2, ',', '.') }} €</p>
    <p><strong>Umsatz ohne Trinkgeld:</strong> {{ number_format($umsatzOhneTrinkgeldGesamt, 2, ',', '.') }} €</p>
    <p><strong>Fahreranteil gesamt:</strong> {{ number_format($fahreranteilGesamt, 2, ',', '.') }} €</p>
    <p><strong>Diesel mit Karte:</strong> {{ number_format($dieselKarteGesamt, 2, ',', '.') }} €</p>
    <p><strong>Diesel bar:</strong> {{ number_format($dieselBarGesamt, 2, ',', '.') }} €</p>

    <hr>

    <p>
        <a href="{{ route('fahrer.index') }}">Zu den Fahrern</a>
        <a href="{{ route('wochen-eintraege.index') }}">Zu den Wocheneinträgen</a>
        <a href="{{ route('bank-bewegungen.index') }}">Zum Bankbuch</a>
        <a href="{{ route('barkasse-bewegungen.index') }}">Zur Barkasse</a>
    </p>
@endsection