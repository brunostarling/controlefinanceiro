<?php /** @var array $items */ ?>
<div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <div>
        <h2 class="text-xl font-semibold text-slate-800">Projetos</h2>
        <p class="text-sm text-slate-500">Analise o desempenho financeiro de cada cliente e identifique oportunidades.</p>
    </div>
    <button class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-brand-700" type="button" data-modal-target="modalProjeto">
        <i class="bi bi-plus-lg"></i>
        Novo projeto
    </button>
</div>

<section class="mt-6 rounded-3xl bg-white p-6 shadow-soft">
    <?php if (empty($items)): ?>
        <div class="rounded-2xl border border-dashed border-slate-200 px-6 py-10 text-center text-sm text-slate-500">
            Nenhum projeto cadastrado. Adicione seus principais clientes e acompanhe a rentabilidade.
        </div>
    <?php else: ?>
        <div class="overflow-hidden rounded-2xl border border-slate-100">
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
                    <?php foreach ($items as $item): ?>
                        <?php $rent = (float) ($item['rentabilidade'] ?? 0); ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-700"><?= htmlspecialchars($item['nome']) ?></td>
                            <td class="px-4 py-3 text-slate-600">R$ <?= number_format((float) $item['total_receitas'], 2, ',', '.') ?></td>
                            <td class="px-4 py-3 text-slate-600">R$ <?= number_format((float) $item['total_despesas'], 2, ',', '.') ?></td>
                            <td class="px-4 py-3 font-semibold <?= $rent >= 0 ? 'text-emerald-600' : 'text-red-500' ?>">R$ <?= number_format($rent, 2, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<div id="modalProjeto" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 px-4 py-6">
    <div class="w-full max-w-lg rounded-3xl bg-white shadow-soft">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h3 class="text-lg font-semibold text-slate-800">Cadastrar projeto</h3>
            <button class="text-slate-400 hover:text-slate-600" data-modal-close>
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form class="space-y-4 px-6 py-6">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-600">Nome do projeto</label>
                <input type="text" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500" required>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-600">Descrição</label>
                <textarea class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500" rows="4"></textarea>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-brand-200 hover:text-brand-600" data-modal-close>Cancelar</button>
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-lg transition hover:bg-brand-700">Salvar projeto</button>
            </div>
        </form>
    </div>
</div>
