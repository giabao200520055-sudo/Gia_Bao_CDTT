<x-layout-admin>
    <x-slot:title>Dashboard Quản trị</x-slot:title>
    <x-slot:header>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </x-slot:header>

    {{-- Thêm một chút style để tùy chỉnh scrollbar và màu nền gradient --}}
    <style>
        body {
            background-color: #0f172a; /* fallback */
        }
        .main-bg {
            background-image: linear-gradient(145deg, #0f172a 0%, #1e1b4b 100%);
        }
        /* Tùy chỉnh thanh cuộn cho hợp với theme tối */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #1e293b;
        }
        ::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
    </style>

    <section class="main-bg min-h-screen p-4 sm:p-6 lg:p-8">
        <div class="max-w-7xl mx-auto">
            
            <!-- Header -->
            <header class="flex flex-wrap justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-white">Dashboard Tổng quan</h1>
                    <p class="text-slate-400 mt-1">Chào mừng trở lại, cùng xem hôm nay có gì mới nhé!</p>
                </div>
                <div class="flex items-center gap-2 bg-slate-800/50 border border-slate-700 rounded-lg px-3 py-2">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                     <span class="text-white font-medium text-sm">Tháng 9, 2025 - Tháng 10, 2025</span>
                </div>
            </header>

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                
                <!-- Stat Cards -->
                <div class="glass-card xl:col-span-1">
                    <div class="flex items-center gap-4">
                        <div class="bg-sky-500/20 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01" /></svg>
                        </div>
                        <div>
                            <p class="text-sm text-slate-400">Doanh thu hôm nay</p>
                            <p class="text-2xl font-bold text-white">30.000.000đ</p>
                        </div>
                    </div>
                    <p class="text-sm text-green-400 mt-2">+55% so với tuần trước</p>
                </div>
                
                <div class="glass-card xl:col-span-1">
                     <div class="flex items-center gap-4">
                        <div class="bg-fuchsia-500/20 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-fuchsia-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        </div>
                        <div>
                            <p class="text-sm text-slate-400">Người dùng hôm nay</p>
                            <p class="text-2xl font-bold text-white">2,300</p>
                        </div>
                    </div>
                    <p class="text-sm text-green-400 mt-2">+3% so với tháng trước</p>
                </div>

                <div class="glass-card xl:col-span-1">
                    <div class="flex items-center gap-4">
                        <div class="bg-amber-500/20 p-3 rounded-lg">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                        <div>
                            <p class="text-sm text-slate-400">Khách hàng mới</p>
                            <p class="text-2xl font-bold text-white">3,462</p>
                        </div>
                    </div>
                    <p class="text-sm text-red-400 mt-2">-2% so với hôm qua</p>
                </div>

                <div class="glass-card xl:col-span-1">
                     <div class="flex items-center gap-4">
                        <div class="bg-emerald-500/20 p-3 rounded-lg">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                        </div>
                        <div>
                            <p class="text-sm text-slate-400">Tổng doanh thu</p>
                            <p class="text-2xl font-bold text-white">150.000.000đ</p>
                        </div>
                    </div>
                    <p class="text-sm text-green-400 mt-2">+5% so với tháng trước</p>
                </div>
                
                <!-- Main Chart -->
                <div class="glass-card lg:col-span-3 xl:col-span-2 row-span-2">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-lg font-semibold text-white">Doanh số bán hàng</h2>
                            <p class="text-slate-400 text-sm mt-1">(+15%) so với hôm qua</p>
                        </div>
                        <div class="flex gap-1 bg-slate-700/60 p-1 rounded-lg text-xs">
                             <button class="text-white px-2 py-1 rounded">Ngày</button>
                             <button class="text-slate-400 hover:text-white px-2 py-1 rounded">Tuần</button>
                             <button class="text-slate-400 hover:text-white px-2 py-1 rounded">Tháng</button>
                        </div>
                    </div>
                    <div class="mt-4 h-80">
                         <canvas id="dailySalesChart"></canvas>
                    </div>
                </div>
                
                <!-- Doughnut Chart -->
                <div class="glass-card xl:col-span-2">
                     <h2 class="text-lg font-semibold text-white">Hiệu suất công việc</h2>
                     <p class="text-slate-400 text-sm mt-1">Tổng quan công việc đã hoàn thành</p>
                     <div class="mt-4 h-48 flex items-center justify-center">
                         <canvas id="completedTasksChart"></canvas>
                     </div>
                </div>
                
                <!-- Bar Chart -->
                <div class="glass-card xl:col-span-2">
                    <h2 class="text-lg font-semibold text-white">Lượt xem Website</h2>
                    <p class="text-slate-400 text-sm mt-1">Dữ liệu trong 7 ngày qua</p>
                    <div class="mt-4 h-48">
                         <canvas id="websiteViewChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CSS cho Glassmorphism Card -->
    <style>
        .glass-card {
            background: rgba(30, 41, 59, 0.5); /* bg-slate-800/50 */
            border-radius: 1rem; /* rounded-2xl */
            border: 1px solid rgba(100, 116, 139, 0.3); /* border-slate-600/60 */
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            padding: 1.5rem; /* p-6 */
        }
    </style>

    <!-- Script Chart.js được nâng cấp -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const chartFontColor = 'rgba(203, 213, 225, 0.8)'; // text-slate-300
            const chartGridColor = 'rgba(100, 116, 139, 0.2)'; // border-slate-600/40

            // Biểu đồ Doanh số bán hàng (Line Chart)
            const ctxSales = document.getElementById('dailySalesChart').getContext('2d');
            const salesGradient = ctxSales.createLinearGradient(0, 0, 0, 300);
            salesGradient.addColorStop(0, 'rgba(56, 189, 248, 0.4)');
            salesGradient.addColorStop(1, 'rgba(56, 189, 248, 0)');
            
            new Chart(ctxSales, {
                type: 'line',
                data: {
                    labels: ['T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                    datasets: [{
                        label: 'Doanh số',
                        data: [100, 200, 300, 250, 600, 400, 500, 450, 600],
                        borderColor: '#38bdf8', // sky-400
                        backgroundColor: salesGradient,
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#38bdf8',
                        pointBorderColor: '#0f172a',
                        pointBorderWidth: 2,
                        pointRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            ticks: { color: chartFontColor, padding: 10 },
                            grid: { display: false }
                        },
                        y: {
                            ticks: { color: chartFontColor, padding: 10 },
                            grid: { color: chartGridColor, borderDash: [5, 5] },
                            beginAtZero: true
                        }
                    }
                }
            });

            // Biểu đồ Lượt xem Website (Bar Chart)
            const ctxViews = document.getElementById('websiteViewChart').getContext('2d');
            const viewsGradient = ctxViews.createLinearGradient(0, 0, 0, 200);
            viewsGradient.addColorStop(0, '#a78bfa'); // violet-400
            viewsGradient.addColorStop(1, '#6d28d9'); // violet-700
            
            new Chart(ctxViews, {
                type: 'bar',
                data: {
                    labels: ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'],
                    datasets: [{
                        label: 'Lượt xem',
                        data: [20, 30, 40, 25, 45, 30, 50],
                        backgroundColor: viewsGradient,
                        borderRadius: 6,
                        barPercentage: 0.6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            ticks: { color: chartFontColor },
                            grid: { display: false }
                        },
                        y: {
                            ticks: { display: false },
                            grid: { display: false },
                            beginAtZero: true
                        }
                    }
                }
            });

            // Biểu đồ Công việc hoàn thành (Doughnut Chart)
            const ctxTasks = document.getElementById('completedTasksChart').getContext('2d');
            new Chart(ctxTasks, {
                type: 'doughnut',
                data: {
                    labels: ['Hoàn thành', 'Chưa xong'],
                    datasets: [{
                        data: [75, 25],
                        backgroundColor: ['#22c55e', '#475569'], // green-500, slate-600
                        borderWidth: 0,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: chartFontColor,
                                usePointStyle: true,
                                padding: 20
                            }
                        },
                        tooltip: {
                             callbacks: {
                                label: function(context) {
                                    return `${context.label}: ${context.raw}%`;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-layout-admin>
