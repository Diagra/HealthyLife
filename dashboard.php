<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VitalTrack • Health Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600&display=swap');
        
        :root {
            --primary: #00d4aa;
        }
        
        * {
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
        }
        
        body {
            font-family: 'Inter', system_ui, sans-serif;
        }
        
        .heading-font {
            font-family: 'Space Grotesk', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
        }
        
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 25px 25px 0 -10px rgb(0 212 170);
        }

        .nav-link {
            position: relative;
        }
        
        .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: -2px;
            left: 0;
            background-color: #00d4aa;
        }
        
        .nav-link:hover:after {
            width: 100%;
        }
        
        .stat-number {
            font-variant-numeric: tabular-nums;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-teal-50 min-h-screen pb-12">

    <!-- HEADER / NAV -->
    <nav class="bg-white border-b border-slate-200 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">
            <div class="flex items-center gap-x-3">
                <div class="w-10 h-10 bg-teal-500 rounded-2xl flex items-center justify-center text-white text-2xl shadow-inner">
                    ❤️
                </div>
                <h1 class="heading-font text-3xl font-semibold tracking-[-1px] text-slate-900">VitalTrack</h1>
            </div>
            
            <div class="hidden md:flex items-center gap-x-8 text-slate-700 font-medium">
                <a onclick="showSection('dashboard')" class="nav-link cursor-pointer flex items-center gap-x-1">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
                <a onclick="showSection('log')" class="nav-link cursor-pointer flex items-center gap-x-1">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Log Activity</span>
                </a>
                <a onclick="showSection('progress')" class="nav-link cursor-pointer flex items-center gap-x-1">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Progress</span>
                </a>
                <a onclick="showSection('history')" class="nav-link cursor-pointer flex items-center gap-x-1">
                    <i class="fa-solid fa-history"></i>
                    <span>History</span>
                </a>
                <a href="articles.php" class="nav-link cursor-pointer flex items-center gap-x-1">
                    <i class="fa-solid fa-newspaper"></i>
                    <span>Articles</span>
                </a>
            </div>

            <div class="flex items-center gap-x-4">
                <div class="flex items-center bg-slate-100 rounded-3xl px-4 py-1 text-sm font-medium text-slate-600">
                    <i class="fa-solid fa-calendar-day mr-2"></i>
                    <span id="current-date" class="font-mono"></span>
                </div>
                
                <span class="text-sm font-medium text-slate-700">
                    Hi, <?= htmlspecialchars($_SESSION['full_name']) ?>!
                </span>
                
                <a href="logout.php" 
                   class="flex items-center justify-center w-10 h-10 text-slate-500 hover:text-red-500 rounded-2xl hover:bg-red-50">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 pt-8">

        <!-- DASHBOARD SECTION -->
        <div id="dashboard-section" class="section">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-4xl font-semibold text-slate-900 heading-font tracking-[-1px]">
                        Good morning, <?= htmlspecialchars($_SESSION['full_name']) ?>! 🌞
                    </h2>
                    <p class="text-slate-500 mt-1">Here's how you're doing today</p>
                </div>
                <button onclick="showSection('log')" 
                        class="bg-teal-500 hover:bg-teal-600 text-white px-8 py-4 rounded-3xl font-semibold flex items-center gap-x-3 shadow-lg shadow-teal-500/30">
                    <i class="fa-solid fa-plus"></i>
                    <span>Log Today's Activity</span>
                </button>
            </div>

            <!-- STATS GRID -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
                <div class="glass border border-slate-200 rounded-3xl p-6 card-hover">
                    <div class="flex justify-between">
                        <div>
                            <div class="text-sm font-medium text-slate-500 flex items-center gap-x-2">
                                <i class="fa-solid fa-shoe-prints"></i>
                                STEPS
                            </div>
                            <div id="steps-today" class="stat-number text-5xl font-semibold text-slate-900 mt-3">0</div>
                            <div class="text-teal-500 text-sm mt-1">of 10,000 goal</div>
                        </div>
                        <div class="text-6xl text-teal-200">👟</div>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full mt-6 overflow-hidden">
                        <div id="steps-progress" class="h-2 bg-teal-500 rounded-full w-0"></div>
                    </div>
                </div>

                <div class="glass border border-slate-200 rounded-3xl p-6 card-hover">
                    <div class="flex justify-between">
                        <div>
                            <div class="text-sm font-medium text-slate-500 flex items-center gap-x-2">
                                <i class="fa-solid fa-glass-water"></i>
                                WATER
                            </div>
                            <div id="water-today" class="stat-number text-5xl font-semibold text-slate-900 mt-3">0 L</div>
                            <div class="text-teal-500 text-sm mt-1">of 3 L goal</div>
                        </div>
                        <div class="text-6xl text-blue-200">💧</div>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full mt-6 overflow-hidden">
                        <div id="water-progress" class="h-2 bg-blue-500 rounded-full w-0"></div>
                    </div>
                </div>

                <div class="glass border border-slate-200 rounded-3xl p-6 card-hover">
                    <div class="flex justify-between">
                        <div>
                            <div class="text-sm font-medium text-slate-500 flex items-center gap-x-2">
                                <i class="fa-solid fa-fire"></i>
                                CALORIES
                            </div>
                            <div id="calories-today" class="stat-number text-5xl font-semibold text-slate-900 mt-3">0</div>
                            <div class="text-teal-500 text-sm mt-1">burned today</div>
                        </div>
                        <div class="text-6xl text-orange-200">🔥</div>
                    </div>
                </div>

                <div class="glass border border-slate-200 rounded-3xl p-6 card-hover">
                    <div class="flex justify-between">
                        <div>
                            <div class="text-sm font-medium text-slate-500 flex items-center gap-x-2">
                                <i class="fa-solid fa-moon"></i>
                                SLEEP
                            </div>
                            <div id="sleep-today" class="stat-number text-5xl font-semibold text-slate-900 mt-3">0 hrs</div>
                            <div class="text-teal-500 text-sm mt-1">last night</div>
                        </div>
                        <div class="text-6xl text-indigo-200">🌙</div>
                    </div>
                </div>
            </div>

            <!-- QUICK LOG -->
            <div class="bg-white border border-slate-200 rounded-3xl p-8 mb-12">
                <h3 class="font-semibold text-xl mb-6 flex items-center gap-x-3">
                    <i class="fa-solid fa-bolt text-teal-500"></i>
                    Quick Log
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <button onclick="quickLog('steps', 1000)" 
                            class="flex flex-col items-center justify-center py-6 bg-slate-50 hover:bg-teal-50 rounded-2xl border border-transparent hover:border-teal-200">
                        <i class="fa-solid fa-shoe-prints text-3xl mb-3 text-teal-500"></i>
                        <span class="font-medium">+1,000 steps</span>
                    </button>
                    <button onclick="quickLog('water', 250)" 
                            class="flex flex-col items-center justify-center py-6 bg-slate-50 hover:bg-blue-50 rounded-2xl border border-transparent hover:border-blue-200">
                        <i class="fa-solid fa-glass-water text-3xl mb-3 text-blue-500"></i>
                        <span class="font-medium">+250 ml water</span>
                    </button>
                    <button onclick="quickLog('calories', 200)" 
                            class="flex flex-col items-center justify-center py-6 bg-slate-50 hover:bg-orange-50 rounded-2xl border border-transparent hover:border-orange-200">
                        <i class="fa-solid fa-fire text-3xl mb-3 text-orange-500"></i>
                        <span class="font-medium">+200 cal burned</span>
                    </button>
                    <button onclick="quickLog('sleep', 1)" 
                            class="flex flex-col items-center justify-center py-6 bg-slate-50 hover:bg-indigo-50 rounded-2xl border border-transparent hover:border-indigo-200">
                        <i class="fa-solid fa-moon text-3xl mb-3 text-indigo-500"></i>
                        <span class="font-medium">+1 hr sleep</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- LOG ACTIVITY SECTION -->
        <div id="log-section" class="section hidden">
            <h2 class="text-4xl font-semibold text-slate-900 heading-font tracking-[-1px] mb-8">Log Today's Activity</h2>
            <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-xl p-10">
                <form id="log-form" onsubmit="handleLogSubmit(event)">
                    <div class="grid grid-cols-2 gap-x-8 gap-y-8">
                        <div>
                            <label class="block text-slate-500 text-sm font-medium mb-2">Date</label>
                            <input type="date" id="log-date" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:outline-none focus:border-teal-500" required>
                        </div>
                        <div>
                            <label class="block text-slate-500 text-sm font-medium mb-2">Steps</label>
                            <input type="number" id="log-steps" placeholder="8247" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:outline-none focus:border-teal-500" required>
                        </div>
                        <div>
                            <label class="block text-slate-500 text-sm font-medium mb-2">Water (ml)</label>
                            <input type="number" id="log-water" placeholder="1800" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:outline-none focus:border-teal-500" required>
                        </div>
                        <div>
                            <label class="block text-slate-500 text-sm font-medium mb-2">Calories Burned</label>
                            <input type="number" id="log-calories" placeholder="1840" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:outline-none focus:border-teal-500" required>
                        </div>
                        <div>
                            <label class="block text-slate-500 text-sm font-medium mb-2">Sleep (hours)</label>
                            <input type="number" step="0.5" id="log-sleep" placeholder="7.5" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:outline-none focus:border-teal-500" required>
                        </div>
                        <div>
                            <label class="block text-slate-500 text-sm font-medium mb-2">Exercise (minutes)</label>
                            <input type="number" id="log-exercise" placeholder="45" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:outline-none focus:border-teal-500" required>
                        </div>
                    </div>
                    
                    <div class="flex gap-x-4 mt-10">
                        <button type="submit" class="flex-1 bg-teal-500 hover:bg-teal-600 text-white font-semibold py-5 rounded-3xl text-lg">
                            Save Activity
                        </button>
                        <button type="button" onclick="showSection('dashboard')" 
                                class="flex-1 border border-slate-300 hover:bg-slate-50 font-semibold py-5 rounded-3xl text-lg">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- PROGRESS SECTION -->
        <div id="progress-section" class="section hidden">
            <h2 class="text-4xl font-semibold text-slate-900 heading-font tracking-[-1px] mb-8">Your Progress</h2>
            <div class="bg-white rounded-3xl p-8 shadow-sm">
                <div class="flex justify-between mb-6">
                    <h3 class="font-semibold text-xl">Last 14 Days Overview</h3>
                    <select id="chart-filter" onchange="updateChart()" class="px-4 py-2 rounded-2xl border border-slate-200 text-sm font-medium">
                        <option value="steps">Steps</option>
                        <option value="water">Water (L)</option>
                        <option value="calories">Calories</option>
                        <option value="sleep">Sleep (hrs)</option>
                    </select>
                </div>
                <canvas id="progress-chart" class="w-full" height="120"></canvas>
            </div>
        </div>

        <!-- HISTORY SECTION -->
        <div id="history-section" class="section hidden">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-4xl font-semibold text-slate-900 heading-font tracking-[-1px]">Activity History</h2>
                <button onclick="clearHistory()" 
                        class="text-red-500 hover:text-red-600 flex items-center gap-x-2 text-sm font-medium">
                    <i class="fa-solid fa-trash"></i>
                    <span>Clear All</span>
                </button>
            </div>
            
            <div id="history-list" class="space-y-4">
                <!-- Populated by JavaScript -->
            </div>
        </div>
    </div>

    <!-- SUCCESS TOAST -->
    <div id="toast" onclick="this.classList.add('hidden')" 
         class="hidden fixed bottom-6 right-6 bg-teal-600 text-white px-8 py-4 rounded-3xl shadow-2xl flex items-center gap-x-3 text-lg font-medium cursor-pointer">
        <i class="fa-solid fa-check-circle"></i>
        <span id="toast-text">Activity saved successfully!</span>
    </div>

    <script>
        let healthData = [];
        let chartInstance = null;

        function getToday() {
            const today = new Date();
            return today.toISOString().split('T')[0];
        }

        async function loadData() {
            try {
                const response = await fetch('api/get_entries.php');
                if (!response.ok) throw new Error('Failed to fetch');
                const rawData = await response.json();
                
                healthData = rawData.map(entry => ({
                    date: entry.entry_date,
                    steps: parseInt(entry.steps) || 0,
                    water: parseInt(entry.water_ml) || 0,
                    calories: parseInt(entry.calories_burned) || 0,
                    sleep: parseFloat(entry.sleep_hours) || 0,
                    exercise: parseInt(entry.exercise_min) || 0
                }));
                
                renderDashboard();
                renderHistory();
            } catch (error) {
                console.error('Could not load data:', error);
                healthData = [];
                renderDashboard();
                renderHistory();
            }
        }

        function renderDashboard() {
            const today = getToday();
            const todayEntry = healthData.find(e => e.date === today) || { steps: 0, water: 0, calories: 0, sleep: 0 };

            document.getElementById('steps-today').textContent = todayEntry.steps.toLocaleString('en-US');
            const stepsPercent = Math.min(Math.round((todayEntry.steps / 10000) * 100), 100);
            document.getElementById('steps-progress').style.width = stepsPercent + '%';

            document.getElementById('water-today').textContent = (todayEntry.water / 1000).toFixed(1) + ' L';
            const waterPercent = Math.min(Math.round((todayEntry.water / 3000) * 100), 100);
            document.getElementById('water-progress').style.width = waterPercent + '%';

            document.getElementById('calories-today').textContent = todayEntry.calories;
            document.getElementById('sleep-today').textContent = todayEntry.sleep + ' hrs';

            const dateEl = document.getElementById('current-date');
            const options = { weekday: 'short', month: 'short', day: 'numeric' };
            dateEl.textContent = new Date().toLocaleDateString('en-US', options);
        }

        async function quickLog(type, amount) {
            const today = getToday();
            let entry = healthData.find(e => e.date === today) || { date: today, steps: 0, water: 0, calories: 0, sleep: 0, exercise: 0 };

            if (type === 'steps') entry.steps += amount;
            else if (type === 'water') entry.water += amount;
            else if (type === 'calories') entry.calories += amount;
            else if (type === 'sleep') entry.sleep += amount;

            const payload = {
                date: entry.date,
                steps: entry.steps,
                water: entry.water,
                calories: entry.calories,
                sleep: entry.sleep,
                exercise: entry.exercise
            };

            try {
                await fetch('api/save_entry.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                await loadData();
                showToast('Quick log saved ✅');
            } catch (e) {
                showToast('Error saving');
            }
        }

        async function handleLogSubmit(e) {
            e.preventDefault();
            const payload = {
                date: document.getElementById('log-date').value,
                steps: parseInt(document.getElementById('log-steps').value),
                water: parseInt(document.getElementById('log-water').value),
                calories: parseInt(document.getElementById('log-calories').value),
                sleep: parseFloat(document.getElementById('log-sleep').value),
                exercise: parseInt(document.getElementById('log-exercise').value)
            };

            try {
                await fetch('api/save_entry.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                await loadData();
                document.getElementById('log-form').reset();
                document.getElementById('log-date').value = getToday();
                showToast('✅ Activity saved successfully!');
                setTimeout(() => showSection('dashboard'), 1200);
            } catch (error) {
                showToast('❌ Failed to save');
            }
        }

        function renderHistory() {
            const container = document.getElementById('history-list');
            container.innerHTML = '';

            if (healthData.length === 0) {
                container.innerHTML = `<div class="text-center py-12 text-slate-400">No entries yet.<br>Start logging your activities!</div>`;
                return;
            }

            healthData.forEach(entry => {
                const date = new Date(entry.date);
                const formattedDate = date.toLocaleDateString('en-US', { 
                    weekday: 'short', month: 'short', day: 'numeric' 
                });

                const div = document.createElement('div');
                div.className = 'bg-white border border-slate-100 rounded-3xl p-6 flex justify-between items-center hover:border-teal-200';
                div.innerHTML = `
                    <div class="flex items-center gap-x-6">
                        <div class="text-center">
                            <div class="text-xs font-medium text-slate-400">${formattedDate}</div>
                            <div class="text-2xl font-semibold text-slate-900">${entry.steps}</div>
                            <div class="text-[10px] text-slate-500 -mt-1">steps</div>
                        </div>
                        <div class="h-12 w-px bg-slate-200"></div>
                        <div class="grid grid-cols-4 gap-x-8 text-sm">
                            <div><span class="text-blue-500">💧</span> ${(entry.water/1000).toFixed(1)} L</div>
                            <div><span class="text-orange-500">🔥</span> ${entry.calories} cal</div>
                            <div><span class="text-indigo-500">🌙</span> ${entry.sleep} hrs</div>
                            <div><span class="text-emerald-500">🏃</span> ${entry.exercise} min</div>
                        </div>
                    </div>
                    <button onclick="deleteEntry('${entry.date}')" class="text-slate-300 hover:text-red-400">
                        <i class="fa-solid fa-trash text-xl"></i>
                    </button>
                `;
                container.appendChild(div);
            });
        }

        async function deleteEntry(date) {
            if (!confirm('Delete this entry?')) return;
            try {
                await fetch('api/delete_entry.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ date: date })
                });
                await loadData();
                showToast('Entry deleted');
            } catch (e) {
                console.error(e);
            }
        }

        async function clearHistory() {
            if (!confirm('Clear ALL your data? This cannot be undone.')) return;
            try {
                await fetch('api/clear_all.php', { method: 'POST' });
                await loadData();
                showToast('All data cleared');
            } catch (e) {
                console.error(e);
            }
        }

        function createChart() {
            const ctx = document.getElementById('progress-chart');
            const recent = [...healthData].reverse().slice(-14);
            const labels = recent.map(entry => {
                const d = new Date(entry.date);
                return d.getDate() + '/' + (d.getMonth() + 1);
            });

            if (chartInstance) chartInstance.destroy();

            chartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Steps',
                        data: recent.map(e => e.steps),
                        borderColor: '#00d4aa',
                        backgroundColor: 'rgba(0, 212, 170, 0.15)',
                        borderWidth: 4,
                        tension: 0.3,
                        pointRadius: 0,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { grid: { color: '#f1f5f9' }, ticks: { color: '#64748b', font: { size: 13 } } },
                        x: { grid: { color: '#f1f5f9' }, ticks: { color: '#64748b', font: { size: 13 } } }
                    }
                }
            });
        }

        function updateChart() {
            if (!chartInstance) return;
            const filter = document.getElementById('chart-filter').value;
            const recent = [...healthData].reverse().slice(-14);
            let dataPoints = [];

            if (filter === 'steps') dataPoints = recent.map(e => e.steps);
            else if (filter === 'water') dataPoints = recent.map(e => e.water / 1000);
            else if (filter === 'calories') dataPoints = recent.map(e => e.calories);
            else if (filter === 'sleep') dataPoints = recent.map(e => e.sleep);

            chartInstance.data.datasets[0].data = dataPoints;
            chartInstance.data.datasets[0].label = filter.charAt(0).toUpperCase() + filter.slice(1);
            chartInstance.update();
        }

        function showSection(section) {
            document.querySelectorAll('.section').forEach(s => s.classList.add('hidden'));
            if (section === 'dashboard') document.getElementById('dashboard-section').classList.remove('hidden');
            else if (section === 'log') {
                document.getElementById('log-section').classList.remove('hidden');
                document.getElementById('log-date').value = getToday();
            }
            else if (section === 'progress') {
                document.getElementById('progress-section').classList.remove('hidden');
                createChart();
            }
            else if (section === 'history') {
                document.getElementById('history-section').classList.remove('hidden');
                renderHistory();
            }
        }

        function showToast(message) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-text').innerHTML = message;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 2800);
        }

        window.onload = function() {
            loadData();
            showSection('dashboard');
        };
    </script>
</body>
</html>