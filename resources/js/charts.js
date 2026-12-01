import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

/* Standar tampilan & animasi halus untuk seluruh grafik Sukasari 1 */
Chart.defaults.font.family = '"Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif';
Chart.defaults.animation.duration = 700;
Chart.defaults.animation.easing = 'easeOutQuart';
Chart.defaults.plugins.tooltip.cornerRadius = 12;
Chart.defaults.plugins.tooltip.padding = 10;

window.Chart = Chart;
