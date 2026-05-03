<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all transactions for the logged-in user, newest first
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY date DESC");
$stmt->execute([$user_id]);
$transactions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Bank | Transaction Ledger</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .bento-card { background: white; border: 1px solid #e2e8f0; border-radius: 24px; }
        .status-pill { padding: 4px 12px; border-radius: 99px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .type-credit { color: #059669; background: #ecfdf5; }
        .type-debit { color: #dc2626; background: #fef2f2; }
    </style>
</head>
<body class="p-6 md:p-12">

    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4 animate__animated animate__fadeIn">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Transaction History</h1>
                <p class="text-gray-500">Review your recent financial activity</p>
            </div>
            <div class="flex gap-3">
                <button class="bg-white border border-gray-200 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">Export PDF</button>
                <a href="dashboard.php" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-indigo-700 transition">Back to Home</a>
            </div>
        </div>

        <!-- Filter Bento Box -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 animate__animated animate__fadeInUp">
            <div class="bento-card p-6 flex flex-col justify-center">
                <p class="text-gray-400 text-xs font-bold uppercase mb-1">Total Spent (Monthly)</p>
                <p class="text-2xl font-bold text-gray-900">$3,420.00</p>
            </div>
            <div class="bento-card p-6 flex flex-col justify-center">
                <p class="text-gray-400 text-xs font-bold uppercase mb-1">Total Received</p>
                <p class="text-2xl font-bold text-green-600">$5,100.00</p>
            </div>
            <div class="md:col-span-2 bento-card p-6 flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase mb-1">Search Records</p>
                    <input type="text" placeholder="Search by name or date..." class="bg-transparent border-none focus:ring-0 text-gray-700 w-full">
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="bento-card overflow-hidden animate__animated animate__fadeInUp animate__delay-1s">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="p-5 text-xs font-bold text-gray-400 uppercase">Date</th>
                        <th class="p-5 text-xs font-bold text-gray-400 uppercase">Description</th>
                        <th class="p-5 text-xs font-bold text-gray-400 uppercase text-center">Type</th>
                        <th class="p-5 text-xs font-bold text-gray-400 uppercase text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (count($transactions) > 0): ?>
                        <?php foreach ($transactions as $tx): ?>
                        <tr class="hover:bg-gray-50/50 transition cursor-pointer">
                            <td class="p-5">
                                <p class="text-sm font-semibold text-gray-900"><?= date('M d, Y', strtotime($tx['date'])) ?></p>
                                <p class="text-xs text-gray-400"><?= date('h:i A', strtotime($tx['date'])) ?></p>
                            </td>
                            <td class="p-5">
                                <p class="text-sm font-medium text-gray-700"><?= htmlspecialchars($tx['description']) ?></p>
                                <p class="text-xs text-gray-400">Ref: #TXN-<?= $tx['id'] ?></p>
                            </td>
                            <td class="p-5 text-center">
                                <span class="status-pill <?= $tx['type'] == 'credit' ? 'type-credit' : 'type-debit' ?>">
                                    <?= $tx['type'] ?>
                                </span>
                            </td>
                            <td class="p-5 text-right font-bold <?= $tx['type'] == 'credit' ? 'text-green-600' : 'text-gray-900' ?>">
                                <?= $tx['type'] == 'credit' ? '+' : '-' ?> $<?= number_format($tx['amount'], 2) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="p-20 text-center text-gray-400">No transactions found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>