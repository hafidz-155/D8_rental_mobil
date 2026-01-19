@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Dashboard</h1>
    <p class="text-slate-500 font-medium mt-2">Welcome back, {{ Auth::user()->name }}! Here's your daily overview.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-tr from-indigo-600 to-purple-700 p-6 text-white shadow-xl shadow-indigo-500/25 group">
        <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-all duration-500 transform group-hover:scale-110 group-hover:rotate-12">
            <i class="fas fa-wallet text-7xl"></i>
        </div>
        <div class="relative z-10">
            <p class="text-indigo-100 text-sm font-semibold mb-1 uppercase tracking-wider">Total Revenue</p>
            <h3 class="text-3xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <div class="mt-4 inline-flex items-center text-xs font-medium text-indigo-50 bg-white/10 px-2.5 py-1 rounded-lg backdrop-blur-sm ring-1 ring-white/20">
                <i class="fas fa-arrow-up mr-1.5"></i> +12% growth
            </div>
        </div>
    </div>

    <div class="group bg-white rounded-2xl p-6 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border border-slate-100 hover:border-blue-500/30 transition-all duration-300 hover:-translate-y-1">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-semibold mb-1 uppercase tracking-wider">Total Bookings</p>
                <h3 class="text-3xl font-bold text-slate-800">{{ $totalBookings }}</h3>
            </div>
            <div class="bg-blue-50 text-blue-600 p-3.5 rounded-xl group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300 shadow-sm">
                 <i class="fas fa-calendar-check text-xl leading-none"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm text-slate-500 font-medium">
             <span class="text-emerald-500 font-bold mr-1 flex items-center"><i class="fas fa-arrow-up text-xs mr-1"></i> 8%</span> vs last month
        </div>
    </div>

    <div class="group bg-white rounded-2xl p-6 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border border-slate-100 hover:border-purple-500/30 transition-all duration-300 hover:-translate-y-1">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-semibold mb-1 uppercase tracking-wider">Fleet Size</p>
                <h3 class="text-3xl font-bold text-slate-800">{{ $totalCars }}</h3>
            </div>
            <div class="bg-purple-50 text-purple-600 p-3.5 rounded-xl group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300 shadow-sm">
                 <i class="fas fa-car text-xl leading-none"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm text-slate-500 font-medium">
             <span class="text-slate-600 font-bold mr-1">Active</span> Vehicles ready
        </div>
    </div>

    <div class="group bg-white rounded-2xl p-6 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border border-slate-100 hover:border-orange-500/30 transition-all duration-300 hover:-translate-y-1">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-semibold mb-1 uppercase tracking-wider">Total Customers</p>
                <h3 class="text-3xl font-bold text-slate-800">{{ $totalUsers }}</h3>
            </div>
            <div class="bg-orange-50 text-orange-600 p-3.5 rounded-xl group-hover:bg-orange-600 group-hover:text-white transition-colors duration-300 shadow-sm">
                 <i class="fas fa-users text-xl leading-none"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm text-slate-500 font-medium">
             <span class="text-emerald-500 font-bold mr-1 flex items-center"><i class="fas fa-arrow-up text-xs mr-1"></i> 15%</span> new users
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="bg-white p-6 rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border border-slate-100/80">
        <div class="flex items-center justify-between mb-6 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Monthly Bookings</h3>
                <p class="text-slate-500 text-sm">Performance overview</p>
            </div>
            <span class="bg-indigo-50 text-indigo-600 text-xs font-bold px-2.5 py-1 rounded-lg">This Year</span>
        </div>
        <div class="relative h-72">
            <canvas id="bookingsChart"></canvas>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border border-slate-100/80">
        <div class="flex items-center justify-between mb-6 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Fleet Status</h3>
                <p class="text-slate-500 text-sm">Current vehicle availability</p>
            </div>
            <i class="fas fa-chart-pie text-slate-400"></i>
        </div>
        <div class="relative h-72 w-full flex items-center justify-center">
            <canvas id="statusChart" style="max-height: 100%; max-width: 100%;"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Config Chart Defaults to match new theme
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#94a3b8'; // Slate 400 for labels
    Chart.defaults.font.size = 13;

    // Monthly Bookings Chart (Indo/Purple Gradient Line)
    const ctxLine = document.getElementById("bookingsChart").getContext('2d');
    const gradientfill = ctxLine.createLinearGradient(0, 0, 0, 400);
    gradientfill.addColorStop(0, 'rgba(79, 70, 229, 0.2)'); // Indigo start
    gradientfill.addColorStop(1, 'rgba(79, 70, 229, 0.01)'); // Indigo fade out

    new Chart(ctxLine, {
        type: "line",
        data: {
            labels: {!! json_encode($monthlyBookings->keys()) !!},
            datasets: [{
                label: "Bookings",
                data: {!! json_encode($monthlyBookings->values()) !!},
                fill: true,
                backgroundColor: gradientfill,
                borderColor: '#4f46e5', // Indigo 600
                borderWidth: 3,
                tension: 0.4, // Smoother curves
                pointRadius: 6,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#4f46e5',
                pointBorderWidth: 2,
                pointHoverRadius: 8,
                pointHoverBorderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b', // Slate 800 background
                    titleColor: '#f1f5f9',
                    bodyColor: '#f1f5f9',
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false, // Hide color box in tooltip
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [4, 4], color: '#e2e8f0', drawBorder: false }, // Lighter grid
                    ticks: { padding: 12, font: { weight: '500' } }
                },
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { padding: 12, font: { weight: '500' } }
                }
            }
        }
    });

    // Car Status Chart (Modern Palette Doughnut)
    new Chart(document.getElementById("statusChart"), {
        type: "doughnut",
        data: {
            labels: {!! json_encode($carStatus->keys()) !!},
            datasets: [{
                data: {!! json_encode($carStatus->values()) !!},
                // Using more modern colors: Emerald, Blue, Amber/Orange, Rose/Red
                backgroundColor: [
                    '#10b981', // Available (Emerald 500)
                    '#3b82f6', // Rented (Blue 500)
                    '#f59e0b', // Maintenance (Amber 500)
                    '#f43f5e'  // Other (Rose 500)
                ],
                borderColor: '#ffffff',
                borderWidth: 2,
                hoverOffset: 15 // Larger pop-out effect on hover
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%', // Thinner donut ring
            layout: {
                padding: 20
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 25,
                        font: { size: 13, weight: '600' },
                        color: '#475569' // Slate 600
                    }
                }
            }
        }
    });
</script>
@endsection