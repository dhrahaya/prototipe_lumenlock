<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LumenLock — Prototipe Platform Jual Foto Aman</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAxMDAgMTAwIiB3aWR0aD0iNTEyIiBoZWlnaHQ9IjUxMiI+CiAgPGRlZnM+CiAgICA8bGluZWFyR3JhZGllbnQgaWQ9ImJnIiB4MT0iMCIgeTE9IjAiIHgyPSIxIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjMWUyOTNiIi8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjMGIxMjIwIi8+PC9saW5lYXJHcmFkaWVudD4KICAgIDxsaW5lYXJHcmFkaWVudCBpZD0iZ29sZCIgeDE9IjAiIHkxPSIwIiB4Mj0iMSIgeTI9IjEiPjxzdG9wIG9mZnNldD0iMCIgc3RvcC1jb2xvcj0iI2ZkZTY4YSIvPjxzdG9wIG9mZnNldD0iMC41IiBzdG9wLWNvbG9yPSIjZmJiZjI0Ii8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjZDk3NzA2Ii8+PC9saW5lYXJHcmFkaWVudD4KICAgIDxyYWRpYWxHcmFkaWVudCBpZD0iZ2xvdyIgY3g9IjUwJSIgY3k9IjUwJSIgcj0iNTAlIj48c3RvcCBvZmZzZXQ9IjAiIHN0b3AtY29sb3I9IiNmYmJmMjQiIHN0b3Atb3BhY2l0eT0iMC4zNSIvPjxzdG9wIG9mZnNldD0iMSIgc3RvcC1jb2xvcj0iI2ZiYmYyNCIgc3RvcC1vcGFjaXR5PSIwIi8+PC9yYWRpYWxHcmFkaWVudD4KICA8L2RlZnM+CiAgPHJlY3Qgd2lkdGg9IjEwMCIgaGVpZ2h0PSIxMDAiIHJ4PSIyMiIgZmlsbD0idXJsKCNiZykiLz4KICA8Y2lyY2xlIGN4PSI1MCIgY3k9IjUwIiByPSI0MCIgZmlsbD0idXJsKCNnbG93KSIvPgogIDxjaXJjbGUgY3g9IjUwIiBjeT0iNTAiIHI9IjM0IiBmaWxsPSJub25lIiBzdHJva2U9InVybCgjZ29sZCkiIHN0cm9rZS13aWR0aD0iNCIvPgogIDxnIHN0cm9rZT0idXJsKCNnb2xkKSIgc3Ryb2tlLXdpZHRoPSIzLjQiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCI+PGxpbmUgeDE9IjUwLjAwIiB5MT0iMzUuMDAiIHgyPSI3MC43MiIgeTI9IjIzLjA0Ii8+PGxpbmUgeDE9IjYyLjk5IiB5MT0iNDIuNTAiIHgyPSI4My43MSIgeTI9IjU0LjQ2Ii8+PGxpbmUgeDE9IjYyLjk5IiB5MT0iNTcuNTAiIHgyPSI2Mi45OSIgeTI9IjgxLjQyIi8+PGxpbmUgeDE9IjUwLjAwIiB5MT0iNjUuMDAiIHgyPSIyOS4yOCIgeTI9Ijc2Ljk2Ii8+PGxpbmUgeDE9IjM3LjAxIiB5MT0iNTcuNTAiIHgyPSIxNi4yOSIgeTI9IjQ1LjU0Ii8+PGxpbmUgeDE9IjM3LjAxIiB5MT0iNDIuNTAiIHgyPSIzNy4wMSIgeTI9IjE4LjU4Ii8+PC9nPgogIDxwb2x5Z29uIHBvaW50cz0iNTAuMDAsMzUuMDAgNjIuOTksNDIuNTAgNjIuOTksNTcuNTAgNTAuMDAsNjUuMDAgMzcuMDEsNTcuNTAgMzcuMDEsNDIuNTAiIGZpbGw9IiMwYjEyMjAiIHN0cm9rZT0idXJsKCNnb2xkKSIgc3Ryb2tlLXdpZHRoPSIyLjYiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KICA8Y2lyY2xlIGN4PSI1MCIgY3k9IjQ3IiByPSI0LjQiIGZpbGw9InVybCgjZ29sZCkiLz4KICA8cGF0aCBkPSJNNDcuMiA0OS41IEw1Mi44IDQ5LjUgTDU0LjYgNTkgTDQ1LjQgNTkgWiIgZmlsbD0idXJsKCNnb2xkKSIvPgo8L3N2Zz4=" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="/css/app.css">
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
@yield('body')
</body>
</html>
