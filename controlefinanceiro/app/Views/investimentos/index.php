<?php /** @var float $total */ ?>
<div class="grid gap-6 xl:grid-cols-3">
    <div class="space-y-6 xl:col-span-1">
        <div class="rounded-3xl bg-white p-6 shadow-soft">
            <span class="text-xs font-semibold uppercase tracking-wide text-brand-600">Investimentos</span>
            <h2 class="mt-3 text-3xl font-semibold text-slate-800">R$ <?= number_format($total, 2, ',', '.') ?></h2>
            <p class="mt-2 text-sm text-slate-500">Valor total acumulado considerando todos os aportes lançados.</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-soft">
            <h3 class="text-base font-semibold text-slate-800">Registrar aporte</h3>
            <p class="mt-1 text-sm text-slate-500">Guarde informações de novos investimentos para acompanhar a evolução.</p>
            <form class="mt-4 space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-600">Valor</label>
                    <input type="number" step="0.01" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500" required>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-600">Tipo de ativo</label>
                    <select class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500">
                        <option>Renda fixa</option>
                        <option>Fundos imobiliários</option>
                        <option>Ações</option>
                        <option>Criptoativos</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-600">Data do aporte</label>
                    <input type="date" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500" required>
                </div>
                <button type="submit" class="w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-brand-700">Salvar aporte</button>
            </form>
        </div>
    </div>
    <div class="xl:col-span-2 rounded-3xl bg-white p-6 shadow-soft">
        <div class="flex flex-col gap-1 border-b border-slate-100 pb-4">
            <h2 class="text-base font-semibold text-slate-800">Evolução dos aportes</h2>
            <p class="text-sm text-slate-500">Visualize a constância dos investimentos ao longo do ano.</p>
        </div>
        <?php
        $labels = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
        $dados = array_fill(1, 12, 0.0);
        foreach ($aportesMensais as $item) {
            $dados[(int) $item['mes']] = (float) $item['total'];
        }
        $chart = [
            'type' => 'bar',
            'data' => [
                'labels' => $labels,
                'datasets' => [[
                    'label' => 'Aportes mensais',
                    'data' => array_values($dados),
                    'backgroundColor' => 'rgba(59, 130, 246, 0.85)',
                ]],
            ],
        ];
        ?>
        <div class="chart-container mt-6">
            <canvas data-chart='<?= json_encode($chart, JSON_THROW_ON_ERROR) ?>'></canvas>
        </div>
    </div>
</div>
