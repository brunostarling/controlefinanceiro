<?php /** @var ?string $error */ ?>
<form action="/login" method="post" class="space-y-4">
    <?php if (!empty($error)): ?>
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($status)): ?>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            <?= htmlspecialchars($status) ?>
        </div>
    <?php endif; ?>
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-700" for="email">E-mail</label>
        <input class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" type="email" name="email" id="email" required autofocus>
    </div>
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-700" for="password">Senha</label>
        <input class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" type="password" name="password" id="password" required>
    </div>
    <div class="flex items-center justify-between text-sm">
        <span class="text-slate-500">Esqueceu a senha? <a class="font-semibold text-brand-600 hover:text-brand-700" href="/forgot-password">Recuperar acesso</a></span>
    </div>
    <button class="w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-brand-700" type="submit">Entrar</button>
    <p class="text-center text-sm text-slate-500">Ainda não possui conta? <a class="font-semibold text-brand-600 hover:text-brand-700" href="/register">Criar agora</a>.</p>
</form>
