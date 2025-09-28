<?php
/** @var array $cards */
/** @var array $receitasMensais */
/** @var array $despesasMensais */
/** @var array $despesasPorCategoria */
/** @var array $despesasPendentes */
/** @var array $projetosRentabilidade */
/** @var array $receitasRecentes */

$meses = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
$receitasData = array_fill(1, 12, 0.0);
foreach ($receitasMensais as $item) {
    $receitasData[(int) $item['mes']] = (float) $item['total'];
}
$despesasData = array_fill(1, 12, 0.0);
foreach ($despesasMensais as $item) {
    $despesasData[(int) $item['mes']] = (float) $item['total'];
}

$saldoEvolucao = [];
$acumulado = 0;
for ($i = 1; $i <= 12; $i++) {
    $acumulado += $receitasData[$i] - $despesasData[$i];
    $saldoEvolucao[] = round($acumulado, 2);
}

$pieLabels = [];
$pieValues = [];
foreach ($despesasPorCategoria as $row) {
    $pieLabels[] = $row['categoria'];
    $pieValues[] = (float) $row['total'];
}

$metaBase = array_sum($receitasData) * 0.2;
$goal = max($metaBase, 1);
$goalProgress = $goal > 0 ? min(max(end($saldoEvolucao) / $goal, 0), 1) : 0;

$lineChart = [
    'type' => 'line',
    'data' => [
        'labels' => $meses,
        'datasets' => [
            [
                'label' => 'Saldo acumulado',
                'data' => $saldoEvolucao,
                'borderColor' => '#6366f1',
                'backgroundColor' => 'rgba(99, 102, 241, 0.15)',
                'tension' => 0.35,
                'fill' => true,
            ],
            [
                'label' => 'Receitas',
                'data' => array_values($receitasData),
                'borderColor' => '#10b981',
                'backgroundColor' => 'rgba(16, 185, 129, 0.12)',
                'tension' => 0.35,
            ],
            [
                'label' => 'Despesas',
                'data' => array_values($despesasData),
                'borderColor' => '#f97316',
                'backgroundColor' => 'rgba(249, 115, 22, 0.12)',
                'tension' => 0.35,
            ],
        ],
    ],
];

$pieChart = [
    'type' => 'doughnut',
    'data' => [
        'labels' => $pieLabels,
        'datasets' => [[
            'data' => $pieValues,
            'backgroundColor' => ['#38bdf8', '#6366f1', '#f97316', '#22c55e', '#ef4444', '#facc15'],
        ]],
    ],
    'options' => [
        'plugins' => [
            'legend' => ['position' => 'bottom'],
        ],
    ],
];

$barChart = [
    'type' => 'bar',
    'data' => [
        'labels' => $meses,
        'datasets' => [
            [
                'label' => 'Receitas',
                'data' => array_values($receitasData),
                'backgroundColor' => 'rgba(16, 185, 129, 0.85)',
            ],
            [
                'label' => 'Despesas',
                'data' => array_values($despesasData),
                'backgroundColor' => 'rgba(239, 68, 68, 0.85)',
            ],
        ],
    ],
];

$money = fn (float $value): string => 'R$ ' . number_format($value, 2, ',', '.');
?>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ($cards as $index => $card):
        $palette = ['gradient-primary','gradient-success','gradient-warning','gradient-danger'];
        $background = $palette[$index % count($palette)];
    ?>
        <div class="rounded-3xl text-white <?= $background ?> p-6 shadow-soft" data-card>
            <p class="text-sm font-medium uppercase tracking-wide text-white/80"><?= htmlspecialchars($card['label']) ?></p>
            <p class="mt-3 text-3xl font-semibold"><?= $money((float) $card['value']) ?></p>
            <div class="mt-4 flex items-center gap-2 text-sm text-white/70">
                <i class="bi bi-<?= htmlspecialchars($card['icon']) ?>"></i>
                <span>Atualizado automaticamente</span>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <div class="xl:col-span-2 rounded-3xl bg-white p-6 shadow-soft">
        <div class="flex flex-col gap-1 border-b border-slate-100 pb-4">
            <h2 class="text-lg font-semibold text-slate-800">Evolução financeira</h2>
            <p class="text-sm text-slate-500">Saldo acumulado em comparação com receitas e despesas mensais.</p>
        </div>
        <div class="chart-container mt-6">
            <canvas data-chart='<?= json_encode($lineChart, JSON_THROW_ON_ERROR) ?>'></canvas>
        </div>
    </div>
    <div class="space-y-6">
        <div class="rounded-3xl bg-white p-6 shadow-soft">
            <h2 class="text-base font-semibold text-slate-800">Despesas por categoria</h2>
            <p class="mt-1 text-sm text-slate-500">Veja para onde o seu orçamento está sendo direcionado.</p>
            <div class="mt-6 h-64">
                <canvas data-chart='<?= json_encode($pieChart, JSON_THROW_ON_ERROR) ?>'></canvas>
            </div>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-soft">
            <h2 class="text-base font-semibold text-slate-800">Meta financeira</h2>
            <p class="mt-1 text-sm text-slate-500">Progresso em relação à meta anual definida (20% das receitas).</p>
            <div class="mt-6 h-2 w-full rounded-full bg-slate-200">
                <div class="h-full rounded-full bg-brand-600" style="width: <?= round($goalProgress * 100) ?>%;"></div>
            </div>
            <div class="mt-3 flex justify-between text-xs text-slate-500">
                <span>Meta: <?= $money($goal) ?></span>
                <span><?= round($goalProgress * 100) ?>% alcançado</span>
            </div>
        </div>
    </div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-2">
    <div class="rounded-3xl bg-white p-6 shadow-soft">
        <div class="flex flex-col gap-1 border-b border-slate-100 pb-4">
            <h2 class="text-base font-semibold text-slate-800">Comparativo mensal</h2>
            <p class="text-sm text-slate-500">Receitas e despesas registradas mês a mês.</p>
        </div>
        <div class="chart-container mt-6">
            <canvas data-chart='<?= json_encode($barChart, JSON_THROW_ON_ERROR) ?>'></canvas>
        </div>
    </div>
    <div class="rounded-3xl bg-white p-6 shadow-soft">
        <div class="flex flex-col gap-1 border-b border-slate-100 pb-4">
            <h2 class="text-base font-semibold text-slate-800">Despesas pendentes</h2>
            <p class="text-sm text-slate-500">Vencimentos previstos para os próximos 7 dias.</p>
        </div>
        <?php if (empty($despesasPendentes)): ?>
            <div class="mt-6 rounded-2xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">
                Nenhuma despesa pendente foi encontrada.
            </div>
        <?php else: ?>
            <div class="mt-6 overflow-hidden rounded-2xl border border-slate-100">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left">Fornecedor</th>
                            <th class="px-4 py-3 text-left">Valor</th>
                            <th class="px-4 py-3 text-left">Vencimento</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($despesasPendentes as $item): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-medium text-slate-700"><?= htmlspecialchars($item['fornecedor'] ?? '-') ?></td>
                                <td class="px-4 py-3 text-slate-600"><?= $money((float) $item['valor']) ?></td>
                                <td class="px-4 py-3 text-slate-500"><?= date('d/m/Y', strtotime($item['vencimento'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-2">
    <div class="rounded-3xl bg-white p-6 shadow-soft">
        <div class="flex flex-col gap-1 border-b border-slate-100 pb-4">
            <h2 class="text-base font-semibold text-slate-800">Receitas recentes</h2>
            <p class="text-sm text-slate-500">Pedidos mais recentes registrados no sistema.</p>
        </div>
        <?php if (empty($receitasRecentes)): ?>
            <div class="mt-6 rounded-2xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">
                Cadastre novas receitas para acompanhar por aqui.
            </div>
        <?php else: ?>
            <ul class="mt-6 space-y-3">
                <?php foreach ($receitasRecentes as $receita): ?>
                    <li class="rounded-2xl border border-slate-100 px-4 py-3 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-700"><?= htmlspecialchars($receita['cliente'] ?? 'Cliente') ?></p>
                                <p class="text-xs text-slate-500"><?= date('d/m/Y', strtotime($receita['data'])) ?> · <?= htmlspecialchars($receita['status'] ?? 'pendente') ?></p>
                            </div>
                            <span class="text-sm font-semibold text-emerald-600"><?= $money((float) $receita['valor']) ?></span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <div class="rounded-3xl bg-white p-6 shadow-soft">
        <div class="flex flex-col gap-1 border-b border-slate-100 pb-4">
            <h2 class="text-base font-semibold text-slate-800">Rentabilidade por projeto</h2>
            <p class="text-sm text-slate-500">Relacione receitas e despesas para visualizar o desempenho por cliente.</p>
        </div>
        <?php if (empty($projetosRentabilidade)): ?>
            <div class="mt-6 rounded-2xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">
                Ainda não há dados de projetos. Cadastre um novo projeto para começar.
            </div>
        <?php else: ?>
            <div class="mt-6 overflow-hidden rounded-2xl border border-slate-100">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left">Projeto</th>
                            <th class="px-4 py-3 text-left">Receitas</th>
                            <th class="px-4 py-3 text-left">Despesas</th>
                            <th class="px-4 py-3 text-left">Rentabilidade</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($projetosRentabilidade as $projeto): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-medium text-slate-700"><?= htmlspecialchars($projeto['nome']) ?></td>
                                <td class="px-4 py-3 text-slate-600"><?= $money((float) $projeto['total_receitas']) ?></td>
                                <td class="px-4 py-3 text-slate-600"><?= $money((float) $projeto['total_despesas']) ?></td>
                                <?php $rentabilidade = (float) ($projeto['rentabilidade'] ?? 0); ?>
                                <td class="px-4 py-3 font-semibold <?= $rentabilidade >= 0 ? 'text-emerald-600' : 'text-red-500' ?>">
                                    <?= $money($rentabilidade) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
