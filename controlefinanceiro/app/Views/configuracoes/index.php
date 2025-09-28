<?php /** @var array $contas */ ?>
<div class="grid gap-6 xl:grid-cols-2">
    <section class="rounded-3xl bg-white p-6 shadow-soft">
        <h2 class="text-base font-semibold text-slate-800">Preferências do sistema</h2>
        <p class="mt-1 text-sm text-slate-500">Personalize moeda, fuso horário e notificações da plataforma.</p>
        <form class="mt-6 space-y-4">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-600">Moeda padrão</label>
                <select class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="BRL">Real (R$)</option>
                    <option value="USD">Dólar (US$)</option>
                    <option value="EUR">Euro (€)</option>
                </select>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-600">Fuso horário</label>
                <select class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500">
                    <option>America/Sao_Paulo</option>
                    <option>America/New_York</option>
                    <option>Europe/Lisbon</option>
                </select>
            </div>
            <div class="space-y-3">
                <p class="text-sm font-medium text-slate-600">Notificações por e-mail</p>
                <label class="flex items-center gap-3 text-sm text-slate-600">
                    <input class="h-5 w-5 rounded border-slate-200 text-brand-600 focus:ring-brand-500" type="checkbox" checked>
                    Receber alertas de recebimentos
                </label>
                <label class="flex items-center gap-3 text-sm text-slate-600">
                    <input class="h-5 w-5 rounded border-slate-200 text-brand-600 focus:ring-brand-500" type="checkbox" checked>
                    Lembretes de vencimentos
                </label>
            </div>
            <button class="w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-brand-700" type="submit">Salvar alterações</button>
        </form>
    </section>

    <section class="rounded-3xl bg-white p-6 shadow-soft">
        <div class="flex flex-col gap-1 border-b border-slate-100 pb-4">
            <h2 class="text-base font-semibold text-slate-800">Contas bancárias</h2>
            <p class="text-sm text-slate-500">Organize as contas utilizadas para recebimentos e pagamentos.</p>
        </div>
        <div class="mt-4 flex justify-end">
            <button class="inline-flex items-center gap-2 rounded-xl border border-brand-200 bg-white px-3 py-2 text-xs font-semibold text-brand-600 shadow-sm transition hover:bg-brand-50" type="button">
                <i class="bi bi-plus-lg"></i>
                Adicionar conta
            </button>
        </div>
        <?php if (empty($contas)): ?>
            <div class="mt-6 rounded-2xl border border-dashed border-slate-200 px-6 py-10 text-center text-sm text-slate-500">
                Cadastre suas contas bancárias para gerar relatórios mais precisos.
            </div>
        <?php else: ?>
            <ul class="mt-6 space-y-3">
                <?php foreach ($contas as $conta): ?>
                    <li class="flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3 shadow-sm">
                        <div>
                            <p class="text-sm font-semibold text-slate-700"><?= htmlspecialchars($conta['banco']) ?> · <?= htmlspecialchars($conta['conta']) ?></p>
                            <p class="text-xs text-slate-500">Agência <?= htmlspecialchars($conta['agencia']) ?> · <?= htmlspecialchars($conta['tipo']) ?></p>
                        </div>
                        <button class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-brand-200 hover:text-brand-600">Editar</button>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>
