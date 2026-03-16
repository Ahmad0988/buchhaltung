@extends('layouts.app')

@section('content')
    <h1>Barkassebewegungen</h1>

    @if(session('erfolg'))
    <div class="meldung">{{ session('erfolg') }}</div>
@endif

<p>
    <a href="{{ route('wochen-eintraege.index') }}">Zu den Wocheneinträgen</a>
    <a href="{{ route('barkasse-bewegungen.create') }}">Manuelle Barkassebewegung anlegen</a>
     <a href="{{ route('kassenbuch.index') }}">Zum Kassenbuch</a>
</p>

<form method="GET" action="{{ route('barkasse-bewegungen.index') }}" style="margin-bottom: 20px;">
    <div style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
        <div>
            <label for="monat_filter">Schnellwahl</label>
            <select name="monat_filter" id="monat_filter">
                <option value="">Keine Schnellwahl</option>
                <option value="dieser_monat" @selected(($monatFilter ?? '') === 'dieser_monat')>Dieser Monat</option>
                <option value="letzter_monat" @selected(($monatFilter ?? '') === 'letzter_monat')>Letzter Monat</option>
                <option value="dieses_jahr" @selected(($monatFilter ?? '') === 'dieses_jahr')>Dieses Jahr</option>
            </select>
        </div>

        <div>
            <label for="von">Von</label>
            <input type="date" name="von" id="von" value="{{ $von ?? '' }}">
        </div>

        <div>
            <label for="bis">Bis</label>
            <input type="date" name="bis" id="bis" value="{{ $bis ?? '' }}">
        </div>

        <div>
            <label for="kategorie">Kategorie</label>
            <select name="kategorie" id="kategorie">
                <option value="">Alle Kategorien</option>
                @foreach($kategorien as $eintrag)
                    <option value="{{ $eintrag }}" @selected(($kategorie ?? '') === $eintrag)>
                        {{ $eintrag }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <button type="submit">Filtern</button>
        </div>

        <div>
            <a href="{{ route('barkasse-bewegungen.index') }}">Filter zurücksetzen</a>
        </div>
    </div>
</form>

    <p><strong>Gesamte Eingänge:</strong> {{ number_format($eingang, 2, ',', '.') }} €</p>
    <p><strong>Gesamte Ausgänge:</strong> -{{ number_format($ausgang, 2, ',', '.') }} €</p>
    <p><strong>Anfangssaldo vor Zeitraum:</strong> {{ number_format($anfangssaldo, 2, ',', '.') }} €</p>
<p><strong>Gesamte Eingänge im Zeitraum:</strong> {{ number_format($eingang, 2, ',', '.') }} €</p>
<p><strong>Gesamte Ausgänge im Zeitraum:</strong> -{{ number_format($ausgang, 2, ',', '.') }} €</p>
<p><strong>Saldo im Zeitraum:</strong> {{ number_format($bewegungssaldo, 2, ',', '.') }} €</p>
<p><strong>Endsaldo:</strong> {{ number_format($endsaldo, 2, ',', '.') }} €</p>
@if($von || $bis)
    <p>
        <strong>Zeitraum:</strong>
        {{ $von ?: 'Anfang' }} bis {{ $bis ?: 'Heute' }}
    </p>
@endif


    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Datum</th>
                <th>Kategorie</th>
                <th>Eingang</th>
                <th>Ausgang</th>
                <th>Saldo</th>
                <th>Beschreibung</th>
                <th>Herkunft</th>
                <th>Aktionen</th>
                
            </tr>
        </thead>
        <tbody>
            @forelse($bewegungen as $bewegung)
                <tr>
                    <td>{{ $bewegung->id }}</td>
                    <td>{{ $bewegung->datum?->format('d.m.Y') ?? '-' }}</td>
                    <td>{{ $bewegung->kategorie }}</td>

                    <td>
                        @if($bewegung->typ === 'eingang')
                            {{ number_format($bewegung->betrag, 2, ',', '.') }} €
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        @if($bewegung->typ === 'ausgang')
                            -{{ number_format($bewegung->betrag, 2, ',', '.') }} €
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        {{ number_format($bewegung->laufender_saldo, 2, ',', '.') }} €
                    </td>

                    <td>{{ $bewegung->beschreibung }}</td>
                    <td>
    @if($bewegung->ist_manuell)
        <span class="badge badge-manuell">Manuell</span>
    @else
        <span class="badge badge-automatisch">Automatisch</span>
    @endif
</td>
                    <td>
                        @if($bewegung->ist_manuell)
                            <a href="{{ route('barkasse-bewegungen.edit', $bewegung) }}">Bearbeiten</a>

                            <form action="{{ route('barkasse-bewegungen.destroy', $bewegung) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Wirklich löschen?')">Löschen</button>
                            </form>
                        @else
                            @if($bewegung->wochen_eintrag_id)
                                <a href="{{ route('wochen-eintraege.edit', $bewegung->wochen_eintrag_id) }}">
                                    Quelle bearbeiten
                                </a>
                            @else
                                -
                            @endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Keine Barkassebewegungen vorhanden.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection