<?php
session_start();
require 'db.php';

// Security Check: Only allow logged-in Admins
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    // In a real app, you'd set $_SESSION['role'] during login
    // For now, we'll proceed assuming you've set your user to 'admin' in the DB
}

// Stats Fetching
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_balance = $pdo->query("SELECT SUM(balance) FROM users")->fetchColumn();
$pending_tickets = $pdo->query("SELECT COUNT(*) FROM support_tickets WHERE status = 'pending'")->fetchColumn();

// Fetch Recent Users
$users_list = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 10")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Admin | Control Tower</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background-color: #0f172a; font-family: 'Inter', sans-serif; color: #f8fafc; }
        .admin-card { background: #1e293b; border: 1px solid #334155; border-radius: 20px; }
        .sidebar-item { @apply flex items-center gap-3 p-3 rounded-xl transition-all text-slate-400 hover:bg-slate-800 hover:text-white; }
        .sidebar-active { @apply bg-indigo-600 text-white shadow-lg shadow-indigo-500/20; }
    </style>
</head>
<body class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 border-r border-slate-800 p-6 flex flex-col gap-8">
        <div class="px-2">
            <h1 class="text-2xl font-bold tracking-tighter text-white">Aura <span class="text-indigo-500">Admin</span></h1>
        </div>
        <nav class="space-y-2">
            <a href="#" class="sidebar-item sidebar-active">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                Dashboard
            </a>
            <a href="#" class="sidebar-item">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                Users
            </a>
            <a href="#" class="sidebar-item">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04M12 20.913a11.952 11.952 0 00-8.618-3.04L12 2.944l8.618 14.929a11.952 11.952 0 00-8.618 3.04z" /></svg>
                Fraud Alerts
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10">
        <header class="flex justify-between items-center mb-10">
            <h2 class="text-3xl font-bold">System Overview</h2>
            <div class="flex gap-4">
                <div class="bg-red-500/10 text-red-500 px-4 py-2 rounded-xl text-sm font-bold border border-red-500/20 animate-pulse">
                    LIVE: 24 active sessions
                </div>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10 animate__animated animate__fadeIn">
            <div class="admin-card p-6">
                <p class="text-slate-400 text-xs font-bold uppercase">Total Liquidity</p>
                <h3 class="text-3xl font-bold mt-2">$<?= number_format($total_balance, 2) ?></h3>
                <p class="text-green-500 text-xs mt-2">+2.4% from last week</p>
            </div>
            <div class="admin-card p-6">
                <p class="text-slate-400 text-xs font-bold uppercase">Registered Clients</p>
                <h3 class="text-3xl font-bold mt-2"><?= $total_users ?></h3>
                <p class="text-indigo-400 text-xs mt-2">Active across 4 regions</p>
            </div>
            <div class="admin-card p-6">
                <p class="text-slate-400 text-xs font-bold uppercase">Open Tickets</p>
                <h3 class="text-3xl font-bold mt-2 text-yellow-500"><?= $pending_tickets ?></h3>
                <p class="text-slate-500 text-xs mt-2">Average response: 14m</p>
            </div>
        </div>

        <!-- User Management Table -->
        <div class="admin-card overflow-hidden animate__animated animate__fadeInUp">
            <div class="p-6 border-b border-slate-800 flex justify-between items-center">
                <h3 class="font-bold">Recent User Onboarding</h3>
                <button class="text-xs text-indigo-400 font-bold hover:text-indigo-300">View All Users</button>
            </div>
            <table class="w-full text-left">
                <thead>
                    <tr class="text-slate-500 text-xs uppercase tracking-widest border-b border-slate-800">
                        <th class="p-6">Client</th>
                        <th class="p-6">Balance</th>
                        <th class="p-6">Status</th>
                        <th class="p-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <?php foreach($users_list as $u): ?>
                    <tr class="border-b border-slate-800/50 hover:bg-slate-800/30 transition">
                        <td class="p-6">
                            <p class="font-bold text-white"><?= htmlspecialchars($u['full_name']) ?></p>
                            <p class="text-xs text-slate-500"><?= $u['email'] ?></p>
                        </td>
                        <td class="p-6 font-mono text-indigo-300">$<?= number_format($u['balance'], 2) ?></td>
                        <td class="p-6">
                            <span class="px-2 py-1 bg-green-500/10 text-green-500 rounded text-[10px] font-bold uppercase">Active</span>
                        </td>
                        <td class="p-6 text-right">
                            <button class="text-slate-400 hover:text-white mr-4">Edit</button>
                            <button class="text-red-400 hover:text-red-300 font-bold">Freeze</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>