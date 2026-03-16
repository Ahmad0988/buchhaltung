@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Fahrer anlegen</h1>

    <form action="{{ route('fahrer.store') }}" method="POST">
        @csrf

        <div>
            <label>Fahrer-UUID</label>
            <input type="text" name="fahrer_uuid" value="{{ old('fahrer_uuid') }}">
        </div>

        <div>
            <label>Vorname</label>
            <input type="text" name="vorname" value="{{ old('vorname') }}">
        </div>

        <div>
            <label>Nachname</label>
            <input type="text" name="nachname" value="{{ old('nachname') }}">
        </div>

        <div>
            <label>Fahrzeugnummer</label>
            <input type="text" name="fahrzeugnummer" value="{{ old('fahrzeugnummer') }}">
        </div>

        <div>
            <label>Aktiv</label>
            <input type="checkbox" name="aktiv" value="1" checked>
        </div>

        <div>
            <label>Notizen</label>
            <textarea name="notizen">{{ old('notizen') }}</textarea>
        </div>

        <button type="submit">Speichern</button>
    </form>
</div>
@endsection