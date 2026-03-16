<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Buchhaltung') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f7f7f7;
            color: #222;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        h1 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        table th {
            background: #f0f0f0;
        }

        a {
            text-decoration: none;
            color: #0d6efd;
            margin-right: 10px;
        }

        button {
            padding: 8px 12px;
            cursor: pointer;
        }

        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        .meldung {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            background: #d1e7dd;
            color: #0f5132;
        }

        .fehler {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            background: #f8d7da;
            color: #842029;
        }

        .aktionen {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        form.inline {
            display: inline;
        }

        .badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: bold;
}

.badge-manuell {
    background: #d1e7dd;
    color: #0f5132;
}

.badge-automatisch {
    background: #cff4fc;
    color: #055160;
}
    </style>
</head>
<body>
    <div class="container">
        @yield('content')
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </div>
</body>
</html>