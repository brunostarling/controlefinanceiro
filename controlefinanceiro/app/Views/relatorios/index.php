<div class="rounded-3xl bg-white p-6 shadow-soft">
    <div class="border-b border-slate-100 pb-4">
        <h2 class="text-xl font-semibold text-slate-800">Relatórios personalizados</h2>
        <p class="mt-1 text-sm text-slate-500">Gere relatórios financeiros filtrando por período, cliente, fornecedor e categoria. Exporte em PDF ou Excel.</p>
    </div>
    <form class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-600">Período inicial</label>
            <input type="date" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-600">Período final</label>
            <input type="date" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-600">Cliente ou fornecedor</label>
            <input type="text" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500" placeholder="Nome">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-600">Categoria</label>
            <select class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500">
                <option value="">Todas</option>
                <option>Design</option>
                <option>Hospedagem</option>
                <option>Marketing</option>
            </select>
        </div>
        <div class="md:col-span-2 xl:col-span-4 flex justify-end gap-3 pt-2">
            <button class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-brand-200 hover:text-brand-600" type="reset">Limpar</button>
            <button class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-lg transition hover:bg-brand-700" type="submit">Gerar relatório</button>
        </div>
    </form>

    <div class="mt-8 flex flex-col items-center justify-center gap-4 rounded-3xl border border-dashed border-slate-200 px-8 py-12 text-center text-sm text-slate-500">
        <p>Os relatórios gerados aparecerão aqui com opções de download.</p>
        <div class="flex flex-wrap items-center justify-center gap-3">
            <button class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-brand-200 hover:text-brand-600" type="button">
                <i class="bi bi-file-earmark-pdf"></i>
                Exportar PDF
            </button>
            <button class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-brand-200 hover:text-brand-600" type="button">
                <i class="bi bi-filetype-xls"></i>
                Exportar Excel
            </button>
        </div>
    </div>
</div>
