import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    BarElement,
    ArcElement,
    RadialLinearScale,
    Title,
    Tooltip,
    Legend,
    Filler,
    ChartOptions
} from 'chart.js';

ChartJS.register(
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    BarElement,
    ArcElement,
    RadialLinearScale,
    Title,
    Tooltip,
    Legend,
    Filler
);

export const commonChartOptions: ChartOptions<any> = {
    responsive: true,
    maintainAspectRatio: false,
    interaction: {
        mode: 'index',
        intersect: false,
    },
    plugins: {
        legend: {
            position: 'top',
            labels: {
                color: 'rgba(156, 163, 175, 1)', // gray-400 for dark mode compatibility
                font: {
                    family: 'inherit',
                    size: 12,
                },
                usePointStyle: true,
                boxWidth: 8,
            }
        },
        tooltip: {
            backgroundColor: 'rgba(28, 25, 23, 0.9)', // Tailwind stone-900
            titleColor: '#fff',
            bodyColor: 'rgba(255, 255, 255, 0.8)',
            padding: 12,
            cornerRadius: 8,
            titleFont: {
                size: 13,
                family: 'inherit',
                weight: 'bold',
            },
            bodyFont: {
                size: 13,
                family: 'inherit',
            },
        }
    },
    scales: {
        y: {
            type: 'linear',
            display: true,
            position: 'left',
            grid: {
                color: 'rgba(156, 163, 175, 0.1)',
            },
            ticks: {
                color: 'rgba(156, 163, 175, 0.8)',
                font: {
                    family: 'inherit',
                    size: 11,
                }
            },
            border: {
                display: false,
            }
        },
        x: {
            grid: {
                display: false,
                color: 'rgba(156, 163, 175, 0.1)',
            },
            ticks: {
                color: 'rgba(156, 163, 175, 0.8)',
                font: {
                    family: 'inherit',
                    size: 11,
                }
            },
            border: {
                display: false,
            }
        }
    },
};

export const commonDoughnutOptions: ChartOptions<'doughnut'> = {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '75%',
    plugins: {
        legend: {
            position: 'right',
            labels: {
                color: 'rgba(156, 163, 175, 1)',
                usePointStyle: true,
                boxWidth: 8,
                padding: 20,
            }
        },
        tooltip: {
            backgroundColor: 'rgba(28, 25, 23, 0.9)',
            titleColor: '#fff',
            bodyColor: 'rgba(255, 255, 255, 0.8)',
            padding: 12,
            cornerRadius: 8,
        }
    }
};
