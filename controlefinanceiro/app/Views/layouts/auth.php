<?php /** @var string $content */ ?>
<!DOCTYPE html>
<html lang="pt-BR" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ? $title . ' · Controle Financeiro' : 'Controle Financeiro') ?></title>
    <meta name="color-scheme" content="light">
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="min-h-screen font-sans text-slate-800 antialiased">
    <div class="flex min-h-screen items-center justify-center px-4 py-12">
        <div class="w-full max-w-md rounded-3xl bg-white shadow-soft">
            <div class="px-8 pb-10 pt-12">
                <div class="text-center">
                    <span class="inline-flex items-center justify-center rounded-full bg-brand-100 px-4 py-2 text-sm font-semibold text-brand-600">Controle Financeiro</span>
                    <h1 class="mt-6 text-2xl font-semibold text-slate-800"><?= htmlspecialchars($title ?? '') ?></h1>
                    <p class="mt-2 text-sm text-slate-500">Gerencie receitas, despesas, investimentos e metas em um só lugar.</p>
                </div>
                <div class="mt-8">
                    <?= $content ?? '' ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
