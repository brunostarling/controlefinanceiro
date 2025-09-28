<?php
/** @var string $title */
/** @var string $content */
/** @var array $user */

$menuItems = [
    ['/dashboard', 'Dashboard', 'speedometer'],
    ['/receitas', 'Receitas', 'cash-stack'],
    ['/despesas', 'Despesas', 'receipt'],
    ['/investimentos', 'Investimentos', 'graph-up'],
    ['/projetos', 'Projetos', 'diagram-3'],
    ['/orcamentos', 'Orçamentos', 'file-earmark-text'],
    ['/relatorios', 'Relatórios', 'bar-chart'],
    ['/configuracoes', 'Configurações', 'gear'],
];
$currentUri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';

$currentDate = date('d/m/Y');
if (class_exists('\\IntlDateFormatter')) {
    $dateFormatter = new \IntlDateFormatter(
        'pt_BR',
        \IntlDateFormatter::LONG,
        \IntlDateFormatter::NONE,
        $_ENV['APP_TIMEZONE'] ?? 'America/Sao_Paulo',
        \IntlDateFormatter::GREGORIAN,
        "d 'de' MMMM 'de' y"
    );
    $formatted = $dateFormatter ? $dateFormatter->format(new DateTimeImmutable()) : false;
    if ($formatted) {
        $currentDate = $formatted;
    }
}
?>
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
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                        },
                    },
                    boxShadow: {
                        soft: '0 20px 45px rgba(15, 23, 42, 0.08)',
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js" defer></script>
    <script src="<?= asset('js/dashboard.js') ?>" defer></script>
</head>
<body class="min-h-screen font-sans text-slate-800 antialiased">
    <div class="min-h-screen flex">
        <aside class="hidden lg:flex w-72 flex-col bg-white border-r border-slate-200">
            <div class="px-6 py-6 border-b border-slate-200">
                <span class="text-xl font-semibold text-brand-600 block">Controle Financeiro</span>
                <p class="mt-1 text-sm text-slate-500">Olá, <?= htmlspecialchars($user['nome'] ?? 'Usuário') ?></p>
            </div>
            <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1">
                <?php foreach ($menuItems as [$uri, $label, $icon]):
                    $active = str_starts_with($currentUri, $uri);
                ?>
                    <a
                        href="<?= $uri ?>"
                        class="group flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition <?= $active ? 'bg-brand-100 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-brand-600' ?>">
                        <i class="bi bi-<?= $icon ?> text-lg"></i>
                        <span><?= htmlspecialchars($label) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="px-6 py-4 border-t border-slate-200">
                <a href="/logout" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-100">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Sair</span>
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="bg-white border-b border-slate-200 px-4 py-4 lg:px-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-semibold text-slate-800"><?= htmlspecialchars($title ?? '') ?></h1>
                        <p class="text-sm text-slate-500"><?= htmlspecialchars($currentDate) ?></p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <p class="text-sm font-medium text-slate-700"><?= htmlspecialchars($user['nome'] ?? '') ?></p>
                            <p class="text-xs text-slate-500"><?= htmlspecialchars($user['email'] ?? '') ?></p>
                        </div>
                        <?php
                        $initials = 'CF';
                        if (!empty($user['nome'])) {
                            $parts = preg_split('/\s+/', trim($user['nome']));
                            $first = mb_substr($parts[0] ?? '', 0, 1, 'UTF-8');
                            $last = mb_substr(end($parts) ?: '', 0, 1, 'UTF-8');
                            $initials = strtoupper($first . $last);
                        }
                        ?>
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-brand-600 text-white text-lg font-semibold shadow-soft">
                            <?= htmlspecialchars($initials) ?>
                        </span>
                    </div>
                </div>
            </header>
            <main class="flex-1 px-4 py-6 lg:px-8">
                <?= $content ?? '' ?>
            </main>
        </div>
    </div>
</body>
</html>
