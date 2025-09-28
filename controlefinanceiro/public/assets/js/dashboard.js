const currencyFormatter = new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
    minimumFractionDigits: 2,
});

function initCharts() {
    document.querySelectorAll('[data-chart]').forEach((canvas) => {
        let config;
        try {
            config = JSON.parse(canvas.getAttribute('data-chart') ?? '{}');
        } catch (error) {
            console.warn('Configuracao de grafico invalida', error);
            return;
        }

        if (!config || !config.type || !config.data) {
            return;
        }

        const ctx = canvas.getContext('2d');
        if (!ctx) {
            return;
        }

        const mergedOptions = Object.assign({
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                    },
                },
                tooltip: {
                    callbacks: {
                        label(context) {
                            if (typeof context.parsed === 'number') {
                                const label = context.dataset.label ?? '';
                                const value = currencyFormatter.format(context.parsed);
                                return label ? label + ': ' + value : value;
                            }
                            return context.formattedValue;
                        },
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback(value) {
                            return currencyFormatter.format(value);
                        },
                    },
                },
            },
        }, config.options ?? {});

        new Chart(ctx, {
            type: config.type,
            data: config.data,
            options: mergedOptions,
        });
    });
}

function initModals() {
    const modalTriggers = document.querySelectorAll('[data-modal-target]');
    const closeButtons = document.querySelectorAll('[data-modal-close]');

    modalTriggers.forEach((trigger) => {
        const targetId = trigger.getAttribute('data-modal-target');
        if (!targetId) {
            return;
        }

        trigger.addEventListener('click', () => {
            const modal = document.getElementById(targetId);
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        });
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const modal = button.closest('[id^="modal"]');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
    });

    document.querySelectorAll('[id^="modal"]').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    if (typeof Chart !== 'undefined') {
        initCharts();
    }
    initModals();
});