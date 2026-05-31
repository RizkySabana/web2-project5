<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Web 2 - Inventaris Lab')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f5f7fb;
            color: #222;
        }

        .navbar {
            background: #1f4e79;
            color: #fff;
            padding: 14px 24px;
        }

        .navbar a {
            color: #fff;
            margin-right: 18px;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
            margin: 24px auto;
            background: #fff;
            padding: 24px;
            borderradius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #1f4e79;
            color: white;
        }

        .btn-warning {
            background: #f0ad4e;
            color: #111;
        }

        .btn-danger {
            background: #d9534f;
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
        }

        .alert-error {
            color: #d9534f;
            font-size: 13px;
            margin-top: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #eaf2f8;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 9px;
            border: 1px solid #ccc;
            border-radius:
                6px;
            box-sizing: border-box;
        }

        label {
            font-weight: bold;
            display: block;
            margin: 12px 0 5px;
        }

        .filter {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 10px;
            align-items: end;
        }

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .footer {
            text-align: center;
            color: #777;
            padding: 20px;
        }
    </style>
</head>

<body>
    @include('partials.navbar')
    <main class="container">
        @yield('content')
    </main>
    <div class="footer">Praktikum Pemrograman Web 2 - Politeknik Takumi</div>
</body>

</html>