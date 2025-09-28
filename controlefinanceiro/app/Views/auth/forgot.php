<form action="/forgot-password" method="post" class="space-y-4">
    <p class="text-sm text-slate-500">Informe o seu e-mail e enviaremos instruções para redefinir sua senha.</p>
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-700" for="email">E-mail</label>
        <input class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" type="email" name="email" id="email" required autofocus>
    </div>
    <button class="w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-brand-700" type="submit">Enviar instruções</button>
    <p class="text-center text-sm text-slate-500">Lembrou a senha? <a class="font-semibold text-brand-600 hover:text-brand-700" href="/login">Entrar</a>.</p>
</form>
