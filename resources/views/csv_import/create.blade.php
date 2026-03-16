@extends('layouts.app')

@section('content')
    <h1>CSV-Import</h1>

    @if(session('erfolg'))
        <div class="meldung">{{ session('erfolg') }}</div>
    @endif

    @if($errors->any())
        <div class="fehler">
            <ul>
                @foreach($errors->all() as $fehler)
                    <li>{{ $fehler }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('csv-import.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="datei">CSV-Datei</label>
            <input type="file" name="datei" id="datei" accept=".csv,.txt" required>
        </div>

        <button type="submit">Importieren</button>
    </form>

    <p>
        <a href="{{ route('wochen-eintraege.index') }}">Zu den Wocheneinträgen</a>
    </p>
@endsection