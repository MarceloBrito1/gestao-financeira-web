import './bootstrap';

// Importa Bootstrap JS
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

// Importa Chart.js
import { Chart, registerables } from 'chart.js';
Chart.register(...registerables);
window.Chart = Chart;
