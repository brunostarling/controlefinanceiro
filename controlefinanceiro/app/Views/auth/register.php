<?php /** @var ?string $error */ ?>
<form action="/register" method="post" class="space-y-4">
    <?php if (!empty($error)): ?>
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-700" for="nome">Nome completo</label>
        <input class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" type="text" name="nome" id="nome" required autofocus>
    </div>
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-700" for="email">E-mail</label>
        <input class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" type="email" name="email" id="email" required>
    </div>
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-700" for="password">Senha</label>
        <input class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" type="password" name="password" id="password" required minlength="6">
    </div>
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-700" for="password_confirmation">Confirmar senha</label>
        <input class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" type="password" name="password_confirmation" id="password_confirmation" required minlength="6">
    </div>
    <button class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-emerald-700" type="submit">Criar conta</button>
    <p class="text-center text-sm text-slate-500">Já possui cadastro? <a class="font-semibold text-brand-600 hover:text-brand-700" href="/login">Entrar</a>.</p>
</form>
