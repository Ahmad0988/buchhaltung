@extends('layouts.app')

@section('content')
    <h1>Wocheneinträge</h1>

    @if(session('erfolg'))
        <div class="meldung">{{ session('erfolg') }}</div>
    @endif

    <p>
        <a href="{{ route('zeitraum-abrechnung.index') }}">Zur Zeitraum-Abrechnung</a>
    <a href="{{ route('fahrer.index') }}">Zur Fahrerübersicht</a>
    <a href="{{ route('wochen-eintraege.create') }}">Neuen Wocheneintrag anlegen</a>
    <a href="{{ route('bank-bewegungen.index') }}">Zum Bankbuch</a>
    <a href="{{ route('barkasse-bewegungen.index') }}">Zur Barkasse</a>
</p>


    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Fahrer</th>
                <th>Wochenbeginn</th>
                <th>Wochenende</th>
                <th>Umsatz</th>
                <th>Trinkgeld</th>
                <th>Umsatz ohne Trinkgeld</th>
                <th>Fahreranteil (40%)</th>
                <th>Aktionen</th>
            </tr>
        </thead>
        <tbody>
            @forelse($wochenEintraege as $eintrag)
                <tr>
                    <td>{{ $eintrag->id }}</td>
                    <td>{{ $eintrag->fahrer->vorname }} {{ $eintrag->fahrer->nachname }}</td>
                    <td>{{ $eintrag->wochenbeginn->format('d.m.Y') }}</td>
                    <td>{{ $eintrag->wochenende->format('d.m.Y') }}</td>
                    <td>{{ number_format($eintrag->umsatz, 2, ',', '.') }} €</td>
                    <td>{{ number_format($eintrag->trinkgeld, 2, ',', '.') }} €</td>
                    <td>{{ number_format($eintrag->umsatz_ohne_trinkgeld, 2, ',', '.') }} €</td>
                    <td>{{ number_format($eintrag->fahrer_anteil, 2, ',', '.') }} €</td>
                    <td class="aktionen">
                        <a href="{{ route('wochen-eintraege.show', $eintrag) }}">Anzeigen</a>
                        <a href="{{ route('wochen-eintraege.edit', $eintrag) }}">Bearbeiten</a>

                        <form action="{{ route('wochen-eintraege.destroy', $eintrag) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Wirklich löschen?')">Löschen</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Keine Wocheneinträge vorhanden.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $wochenEintraege->links() }}
@endsection