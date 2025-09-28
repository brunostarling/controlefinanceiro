<?php /** @var array $items */ ?>
<div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <div>
        <h2 class="text-xl font-semibold text-slate-800">Orçamentos e propostas</h2>
        <p class="text-sm text-slate-500">Crie propostas comerciais, acompanhe status e converta em recebimentos.</p>
    </div>
    <button class="inline-flex items-center gap-2 rounded-xl border border-brand-200 bg-white px-4 py-3 text-sm font-semibold text-brand-600 shadow-sm transition hover:bg-brand-50" type="button" data-modal-target="modalOrcamento">
        <i class="bi bi-plus-lg"></i>
        Novo orçamento
    </button>
</div>

<section class="mt-6 rounded-3xl bg-white p-6 shadow-soft">
    <?php if (empty($items)): ?>
        <div class="rounded-2xl border border-dashed border-slate-200 px-6 py-10 text-center text-sm text-slate-500">
            Você ainda não criou propostas. Clique em “Novo orçamento” para começar.
        </div>
    <?php else: ?>
        <div class="overflow-hidden rounded-2xl border border-slate-100">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Cliente</th>
                        <th class="px-4 py-3 text-left">Projeto</th>
                        <th class="px-4 py-3 text-left">Valor</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Criado em</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($items as $item): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-700"><?= htmlspecialchars($item['cliente'] ?? '-') ?></td>
                            <td class="px-4 py-3 text-slate-500"><?= htmlspecialchars($item['projeto_id'] ?? '-') ?></td>
                            <td class="px-4 py-3 font-semibold text-slate-700">R$ <?= number_format((float) $item['valor'], 2, ',', '.') ?></td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full bg-brand-100 px-3 py-1 text-xs font-semibold text-brand-700">
                                    <?= htmlspecialchars($item['status'] ?? 'enviado') ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-500"><?= isset($item['criado_em']) ? date('d/m/Y', strtotime($item['criado_em'])) : '-' ?></td>
                            <td class="px-4 py-3 text-right">
                                <button class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-brand-200 hover:text-brand-600">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                    Exportar PDF
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<div id="modalOrcamento" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 px-4 py-6">
    <div class="w-full max-w-3xl rounded-3xl bg-white shadow-soft">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h3 class="text-lg font-semibold text-slate-800">Novo orçamento</h3>
            <button class="text-slate-400 hover:text-slate-600" data-modal-close>
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form class="grid gap-4 px-6 py-6 md:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-600">Cliente</label>
                <input type="text" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500" required>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-600">Projeto</label>
                <input type="text" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-600">Valor</label>
                <input type="number" step="0.01" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500" required>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-600">Status</label>
                <select class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="enviado">Enviado</option>
                    <option value="aprovado">Aprovado</option>
                    <option value="rejeitado">Rejeitado</option>
                    <option value="rascunho">Rascunho</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-600">Descrição</label>
                <textarea class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500" rows="4" placeholder="Detalhe escopo, prazos e condições..."></textarea>
            </div>
            <div class="md:col-span-2 flex justify-end gap-3 pt-2">
                <button type="button" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-brand-200 hover:text-brand-600" data-modal-close>Cancelar</button>
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-lg transition hover:bg-brand-700">Salvar orçamento</button>
            </div>
        </form>
    </div>
</div>
