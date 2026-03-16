@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Fahrer bearbeiten</h1>

    <form action="{{ route('fahrer.update', $fahrer) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Fahrer-UUID</label>
            <input type="text" name="fahrer_uuid" value="{{ old('fahrer_uuid', $fahrer->fahrer_uuid) }}">
        </div>

        <div>
            <label>Vorname</label>
            <input type="text" name="vorname" value="{{ old('vorname', $fahrer->vorname) }}">
        </div>

        <div>
            <label>Nachname</label>
            <input type="text" name="nachname" value="{{ old('nachname', $fahrer->nachname) }}">
        </div>

        <div>
            <label>Fahrzeugnummer</label>
            <input type="text" name="fahrzeugnummer" value="{{ old('fahrzeugnummer', $fahrer->fahrzeugnummer) }}">
        </div>

        <div>
            <label>Aktiv</label>
            <input type="checkbox" name="aktiv" value="1" {{ $fahrer->aktiv ? 'checked' : '' }}>
        </div>

        <div>
            <label>Notizen</label>
            <textarea name="notizen">{{ old('notizen', $fahrer->notizen) }}</textarea>
        </div>

        <button type="submit">Aktualisieren</button>
    </form>
</div>
@endsection