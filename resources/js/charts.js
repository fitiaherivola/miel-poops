import Chart from 'chart.js/auto';

const COULEURS = ['#F4A100', '#2C4F3B', '#5E47A8', '#E4693F', '#26703F', '#A86A00', '#14291D', '#FFC94D', '#B3321F'];

// Chaque <canvas data-graphique="{...}"> devient un graphique.
document.querySelectorAll('canvas[data-graphique]').forEach((canvas) => {
    const { type, labels, series } = JSON.parse(canvas.dataset.graphique);
    const rond = type === 'doughnut';

    new Chart(canvas, {
        type,
        data: {
            labels,
            datasets: series.map((serie, i) => ({
                label: serie.nom,
                data: serie.valeurs,
                backgroundColor: rond ? COULEURS : COULEURS[i],
                borderColor: rond ? '#fff' : COULEURS[i],
                borderWidth: type === 'bar' ? 0 : 2,
                cubicInterpolationMode: 'monotone',
            })),
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: rond || series.length > 1, position: 'bottom' } },
            scales: rond ? {} : { y: { beginAtZero: true, ticks: { precision: 0 } } },
        },
    });
});
