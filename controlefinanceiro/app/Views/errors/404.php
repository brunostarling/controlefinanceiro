<?php $title = $title ?? 'Página não encontrada'; ?>
<!DOCTYPE html>
<html lang="pt-BR" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="h-full font-sans text-slate-800 antialiased">
    <div class="flex h-full flex-col items-center justify-center gap-6 px-6 text-center">
        <span class="text-7xl font-bold text-brand-600">404</span>
        <div>
            <h1 class="text-2xl font-semibold">Oops! Página não encontrada.</h1>
            <p class="mt-2 text-sm text-slate-500">A página que você procura pode ter sido removida ou estar temporariamente indisponível.</p>
        </div>
        <a href="/" class="inline-flex items-center rounded-xl bg-brand-600 px-6 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-brand-700">Voltar para o início</a>
    </div>
</body>
</html>
