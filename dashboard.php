<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Bank | Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .bento-card { 
            background: white; 
            border: 1px solid #e2e8f0; 
            border-radius: 24px; 
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .bento-card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1); 
        }
    </style>
</head>
<body class="p-6 md:p-12">

    <!-- Header -->
    <header class="flex justify-between items-center mb-10 animate__animated animate__fadeIn">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Aura Bank</h1>
            <p class="text-gray-500">Welcome back, User</p>
        </div>
        <div class="h-12 w-12 bg-indigo-600 rounded-full flex items-center justify-center text-white font-bold">U</div>
    </header>

    <!-- Bento Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        
        <!-- Balance Card (Large) -->
        <div class="md:col-span-2 bento-card p-8 bg-indigo-600 text-white animate__animated animate__zoomIn">
            <p class="text-indigo-100 uppercase tracking-widest text-xs font-semibold">Total Balance</p>
            <h2 class="text-5xl font-bold mt-2">$24,500.00</h2>
            <div class="mt-8 flex gap-4">
                <a href="transfer.php" class="bg-white text-indigo-600 px-6 py-2 rounded-full font-medium hover:bg-indigo-50 transition">Send</a>
                <a href="profile.php" class="bg-indigo-500 text-white border border-indigo-400 px-6 py-2 rounded-full font-medium hover:bg-indigo-400 transition">Receive</a>
         </div>
        </div>

        <!-- Spending Chart (Medium) -->
        <div class="md:col-span-2 bento-card p-6 animate__animated animate__zoomIn animate__delay-1s">
            <h3 class="font-bold text-gray-800 mb-4">Analytics</h3>
            <canvas id="spendingChart" height="120"></canvas>
        </div>

        <!-- Recent Transactions (Tall) -->
        <div class="md:col-span-2 bento-card p-6 animate__animated animate__fadeInUp animate__delay-2s">
            <h3 class="font-bold text-gray-800 mb-6">Recent Activity</h3>
            <div class="space-y-4">
                <?php
                $txs = [
                    ['name' => 'Apple Store', 'amount' => '-$1,200', 'color' => 'text-red-500'],
                    ['name' => 'Monthly Salary', 'amount' => '+$4,500', 'color' => 'text-green-500'],
                    ['name' => 'Starbucks', 'amount' => '-$15.50', 'color' => 'text-red-500']
                ];
                foreach($txs as $tx): ?>
                <div class="flex justify-between items-center p-3 hover:bg-gray-50 rounded-xl transition cursor-pointer">
                    <span class="font-medium text-gray-700"><?= $tx['name'] ?></span>
                    <span class="<?= $tx['color'] ?> font-bold"><?= $tx['amount'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Quick Actions & Card Info -->
        <div class="md:col-span-1 bento-card p-6 bg-gray-900 text-white animate__animated animate__fadeInUp animate__delay-3s">
            <p class="text-gray-400 text-sm">Virtual Card</p>
            <p class="mt-4 tracking-widest">**** **** **** 8821</p>
            <div class="mt-10 flex justify-between items-end">
                <span class="text-xs uppercase">Exp: 12/28</span>
                <div class="w-10 h-6 bg-orange-400 rounded-md"></div>
            </div>
        </div>

        <div class="md:col-span-1 bento-card p-6 flex flex-col items-center justify-center text-center animate__animated animate__fadeInUp animate__delay-3s">
            <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-sm font-bold">Credit Score</p>
            <p class="text-2xl font-black text-gray-900">780</p>
        </div>

    </div>

    <script>
        const ctx = document.getElementById('spendingChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                datasets: [{
                    label: 'Spending',
                    data: [120, 190, 300, 150, 200, 300],
                    borderColor: '#4f46e5',
                    tension: 0.4,
                    fill: true,
                    backgroundColor: 'rgba(79, 70, 229, 0.1)'
                }]
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { display: false }, x: { grid: { display: false } } } }
        });
    </script>
</body>
</html>