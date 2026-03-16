@extends('layouts.app')

@section('content')
<p>
    <a href="{{ route('wochen-eintraege.index') }}">Zu den Wocheneinträgen</a>
</p>
<div class="container">
    <h1>Fahrer</h1>

    @if(session('erfolg'))
        <div>{{ session('erfolg') }}</div>
    @endif
    <a href="{{ route('monatsuebersicht.index') }}">Zur Monatsübersicht</a>
    

    <a href="{{ route('fahrer.create') }}">Neuen Fahrer anlegen</a>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Fahrer-UUID</th>
                <th>Vorname</th>
                <th>Nachname</th>
                <th>Fahrzeugnummer</th>
                <th>Aktiv</th>
                <th>Aktionen</th>
            </tr>
        </thead>
        <tbody>
            @foreach($fahrer as $eintrag)
                <tr>
                    <td>{{ $eintrag->id }}</td>
                    <td>{{ $eintrag->fahrer_uuid }}</td>
                    <td>{{ $eintrag->vorname }}</td>
                    <td>{{ $eintrag->nachname }}</td>
                    <td>{{ $eintrag->fahrzeugnummer }}</td>
                    <td>{{ $eintrag->aktiv ? 'Ja' : 'Nein' }}</td>
<td>
    <a href="{{ route('fahrer.abrechnung', $eintrag) }}">Abrechnung</a>
    <a href="{{ route('fahrer.edit', $eintrag) }}">Bearbeiten</a>

    <form action="{{ route('fahrer.destroy', $eintrag) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Wirklich löschen?')">
            Löschen
        </button>
    </form>
</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $fahrer->links() }}
</div>
@endsection