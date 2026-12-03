import Chart from 'chart.js/auto';
import { initAttachmentCarousels } from './attachment-carousel';

const ticketStatusCharts = new WeakMap();

function renderTicketStatusCharts() {
    document.querySelectorAll('[data-ticket-status-chart]').forEach((canvas) => {
        const rawData = canvas.dataset.ticketStatusChartData;

        if (!rawData) {
            return;
        }

        let chartData;

        try {
            chartData = JSON.parse(rawData);
        } catch {
            return;
        }

        const existingChart = ticketStatusCharts.get(canvas);

        if (existingChart) {
            existingChart.destroy();
        }

        const chart = new Chart(canvas, {
            type: 'pie',
            data: {
                labels: chartData.map((item) => item.label),
                datasets: [
                    {
                        data: chartData.map((item) => item.value),
                        backgroundColor: ['#3b82f6', '#f59e0b', '#10b981', '#71717a'],
                        borderWidth: 0,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                },
            },
        });

        ticketStatusCharts.set(canvas, chart);
    });
}

document.addEventListener('DOMContentLoaded', renderTicketStatusCharts);
document.addEventListener('livewire:navigated', renderTicketStatusCharts);

document.addEventListener('DOMContentLoaded', initAttachmentCarousels);
document.addEventListener('livewire:navigated', initAttachmentCarousels);
