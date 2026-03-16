@extends('layouts.app')

@section('content')
    <h1>Bank-PDF-Import</h1>

    @php
        $pdfImport = session('bank_pdf_import');
        $vorschau = $pdfImport['bewegungen'] ?? [];
        $originalName = $pdfImport['original_name'] ?? null;
    @endphp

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

    <form action="{{ route('bank-pdf-import.preview') }}" method="POST" enctype="multipart/form-data" style="margin-bottom: 25px;">
        @csrf

        <div>
            <label for="datei">Kontoauszug als PDF</label>
            <input type="file" name="datei" id="datei" accept=".pdf" required>
        </div>

        <button type="submit" style="margin-top: 12px;">Vorschau erstellen</button>
    </form>

    @if($originalName && count($vorschau))
        <hr style="margin: 25px 0;">

        <h2>Vorschau</h2>
        <p><strong>Datei:</strong> {{ $originalName }}</p>
        <p><strong>Erkannte Bewegungen:</strong> {{ count($vorschau) }}</p>

        <div style="overflow-x: auto; margin-top: 15px;">
            <table>
                <thead>
                    <tr>
                        <th>Datum</th>
                        <th>Beschreibung</th>
                        <th>Kategorie</th>
                        <th>Typ</th>
                        <th>Betrag</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vorschau as $bewegung)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($bewegung['datum'])->format('d.m.Y') }}</td>
                            <td>{{ $bewegung['beschreibung'] }}</td>
                            <td>{{ $bewegung['kategorie'] }}</td>
                            <td>{{ $bewegung['typ'] }}</td>
                            <td>{{ number_format($bewegung['betrag'], 2, ',', '.') }} €</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px; display: flex; gap: 12px; flex-wrap: wrap;">
            <form action="{{ route('bank-pdf-import.confirm') }}" method="POST">
                @csrf
                <button type="submit">Import bestätigen</button>
            </form>

            <form action="{{ route('bank-pdf-import.cancel') }}" method="POST">
                @csrf
                <button type="submit">Abbrechen</button>
            </form>
        </div>
    @endif

    <p style="margin-top: 25px;">
        <a href="{{ route('bank-bewegungen.index') }}">Zum Bankbuch</a>
        <a href="{{ route('dashboard') }}">Zum Dashboard</a>
    </p>
@endsection