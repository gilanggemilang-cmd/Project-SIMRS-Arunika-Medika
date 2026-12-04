import './bootstrap';
import Alpine from 'alpinejs';
import {
    createIcons,
    Activity,
    AlertCircle,
    ArrowLeft,
    Banknote,
    Bed,
    BedDouble,
    Bell,
    Building2,
    CalendarCheck2,
    ChartColumn,
    ChartLine,
    CheckCircle2,
    ChevronDown,
    ChevronUp,
    ClipboardList,
    DoorOpen,
    Eye,
    EyeOff,
    GraduationCap,
    HeartPulse,
    Hospital,
    KeyRound,
    LayoutDashboard,
    LogIn,
    LogOut,
    Menu,
    Package,
    Pencil,
    Pill,
    Plus,
    Save,
    Search,
    Shield,
    ShieldCheck,
    Stethoscope,
    Sun,
    Moon,
    Ticket,
    Trash2,
    UserCog,
    Users,
    UserRound,
    X,
} from 'lucide';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
Alpine.start();

const icons = {
    Activity, AlertCircle, ArrowLeft, Banknote, Bed, BedDouble, Bell, Building2,
    CalendarCheck2, ChartColumn, ChartLine, CheckCircle2, ChevronDown, ChevronUp,
    ClipboardList, DoorOpen, Eye, EyeOff, GraduationCap, HeartPulse, Hospital, KeyRound,
    LayoutDashboard,
    LogIn, LogOut, Menu, Package, Pencil, Pill, Plus, Save, Search, Shield,
    ShieldCheck, Stethoscope, Sun, Moon, Ticket, Trash2, UserCog, Users,
    UserRound, X,
};

const renderIcons = () => {
    createIcons({ icons, attrs: { 'stroke-width': 1.8 } });
};

renderIcons();
document.addEventListener('alpine:initialized', renderIcons);

const parseData = (canvas) => ({
    labels: JSON.parse(canvas.dataset.labels || '[]'),
    values: JSON.parse(canvas.dataset.values || '[]'),
});

const isDarkMode = () => document.documentElement.classList.contains('dark');

const chartTheme = () => ({
    grid: isDarkMode() ? 'rgba(148, 163, 184, 0.18)' : '#e2e8f0',
    tick: isDarkMode() ? '#94a3b8' : '#64748b',
});

const dashboardCharts = [];

const chartKunjungan = document.getElementById('chartKunjungan');
if (chartKunjungan) {
    const { labels, values } = parseData(chartKunjungan);
    const { grid, tick } = chartTheme();

    dashboardCharts.push(new Chart(chartKunjungan, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Kunjungan',
                data: values,
                backgroundColor: 'rgba(37, 99, 235, 0.85)',
                hoverBackgroundColor: '#1d4ed8',
                borderRadius: 8,
                maxBarThickness: 36,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, color: tick },
                    grid: { color: grid },
                },
                x: { grid: { display: false }, ticks: { color: tick } },
            },
        },
    }));
}

const chartPendapatan = document.getElementById('chartPendapatan');
if (chartPendapatan) {
    const { labels, values } = parseData(chartPendapatan);
    const { grid, tick } = chartTheme();

    dashboardCharts.push(new Chart(chartPendapatan, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: values,
                borderColor: '#059669',
                backgroundColor: 'rgba(5, 150, 105, 0.12)',
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#059669',
                pointRadius: 3,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (context) => 'Rp ' + Number(context.parsed.y).toLocaleString('id-ID'),
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: tick },
                    grid: { color: grid },
                },
                x: { grid: { display: false }, ticks: { color: tick } },
            },
        },
    }));
}

window.addEventListener('theme-changed', () => {
    const { grid, tick } = chartTheme();

    dashboardCharts.forEach((chart) => {
        chart.options.scales.x.ticks.color = tick;
        chart.options.scales.y.ticks.color = tick;
        chart.options.scales.y.grid.color = grid;
        chart.update();
    });
});
