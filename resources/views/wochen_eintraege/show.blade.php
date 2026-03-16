@extends('layouts.app')

@section('content')
    <h1>Wocheneintrag anzeigen</h1>

    <p>
    <strong>Fahrer:</strong>
    {{ $wochenEintrag->fahrer?->vorname ?? 'Kein Fahrer' }}
    {{ $wochenEintrag->fahrer?->nachname ?? '' }}
</p>
    <p><strong>Wochenbeginn:</strong> {{ $wochenEintrag->wochenbeginn->format('d.m.Y') }}</p>
    <p><strong>Wochenende:</strong> {{ $wochenEintrag->wochenende->format('d.m.Y') }}</p>
    <p><strong>Umsatz:</strong> {{ number_format($wochenEintrag->umsatz, 2, ',', '.') }} €</p>
    <p><strong>Trinkgeld:</strong> {{ number_format($wochenEintrag->trinkgeld, 2, ',', '.') }} €</p>
    <p><strong>Umsatz ohne Trinkgeld:</strong> {{ number_format($wochenEintrag->umsatz_ohne_trinkgeld, 2, ',', '.') }} €</p>
    <p><strong>Fahreranteil (40%):</strong> {{ number_format($wochenEintrag->fahrer_anteil, 2, ',', '.') }} €</p>
    <p><strong>Diesel mit Karte:</strong> {{ number_format($wochenEintrag->diesel_karte, 2, ',', '.') }} €</p>
    <p><strong>Diesel bar:</strong> {{ number_format($wochenEintrag->diesel_bar, 2, ',', '.') }} €</p>
    <p><strong>Banküberweisung:</strong> {{ number_format($wochenEintrag->bank_ueberweisung, 2, ',', '.') }} €</p>
    <p><strong>Bar eingenommen:</strong> {{ number_format($wochenEintrag->bar_eingenommen, 2, ',', '.') }} €</p>
    <p><strong>Notizen:</strong> {{ $wochenEintrag->notizen ?: '-' }}</p>

    <p>
        <a href="{{ route('wochen-eintraege.index') }}">Zurück</a>
    </p>
@endsection