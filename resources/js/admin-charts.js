import Chart from 'chart.js/auto';

window.Chart = Chart;

document.addEventListener('DOMContentLoaded', () => {
    const adminTracerCanvas = document.getElementById('adminTracerChart');
    if (adminTracerCanvas && adminTracerCanvas.dataset.chart) {
        const adminTracerChartData = JSON.parse(adminTracerCanvas.dataset.chart);

        new Chart(adminTracerCanvas, {
            type: 'doughnut',
            data: {
                labels: adminTracerChartData.labels,
                datasets: [{
                    data: adminTracerChartData.values,
                    backgroundColor: ['#006CFF', '#0284C7', '#38BDF8', '#818CF8', '#10B981'],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 4,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleFont: { size: 12, weight: 'bold' },
                        bodyFont: { size: 12 },
                        padding: 10,
                        cornerRadius: 10,
                    },
                },
                cutout: '72%',
            },
        });
    }

    const tracerCanvas = document.getElementById('tracerChart');
    if (tracerCanvas && tracerCanvas.dataset.chart) {
        const tracerData = JSON.parse(tracerCanvas.dataset.chart);

        new Chart(tracerCanvas, {
            type: 'bar',
            data: {
                labels: Object.keys(tracerData).map((k) => k.replace('_', ' ').toUpperCase()),
                datasets: [{
                    label: 'Jumlah Alumni',
                    data: Object.values(tracerData),
                    backgroundColor: '#006CFF',
                    borderRadius: 12,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                    },
                },
            },
        });
    }

    const eventCanvas = document.getElementById('eventChart');
    if (eventCanvas && eventCanvas.dataset.chart) {
        const eventData = JSON.parse(eventCanvas.dataset.chart);

        new Chart(eventCanvas, {
            type: 'line',
            data: {
                labels: eventData.map((item) => item.title),
                datasets: [{
                    label: 'Pendaftar',
                    data: eventData.map((item) => item.registrations),
                    backgroundColor: 'rgba(0,108,255,0.12)',
                    borderColor: '#006CFF',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#006CFF',
                    pointRadius: 4,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                    },
                },
            },
        });
    }
});
