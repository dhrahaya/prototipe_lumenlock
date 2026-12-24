<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>LumenLock</title>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen">
<header class="bg-[#0b1220] text-white border-b-4 border-amber-400">
  <div class="max-w-6xl mx-auto p-4 flex justify-between items-center gap-3">
    <b class="text-xl">LumenLock</b>
    @auth
    <form method="post" action="/logout" class="flex items-center gap-3 text-sm">@csrf
      <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
      <button class="underline">Keluar</button>
    </form>
    @endauth
  </div>
</header>
<main class="max-w-6xl mx-auto p-4 space-y-8">
  @if (session('ok'))<p role="status" class="p-3 rounded bg-emerald-100">{{ session('ok') }}</p>@endif
  @if ($errors->any())<p role="alert" class="p-3 rounded bg-rose-100">{{ $errors->first() }}</p>@endif
  {{ $slot }}
</main>
<script src="/js/app.js"></script>
</body>
</html>
