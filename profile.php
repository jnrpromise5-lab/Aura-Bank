<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch fresh user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Bank | Profile Settings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .bento-card { background: white; border: 1px solid #e2e8f0; border-radius: 24px; }
        .input-field { background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 16px; width: 100%; transition: all 0.3s; }
        .input-field:focus { border-color: #4f46e5; outline: none; background: white; box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); }
    </style>
</head>
<body class="p-6 md:p-12">

    <div class="max-w-5xl mx-auto">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-10 animate__animated animate__fadeIn">
            <a href="dashboard.php" class="p-2 hover:bg-gray-100 rounded-full transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h1 class="text-3xl font-bold text-gray-900">User Profile</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Avatar & Tier Card -->
            <div class="md:col-span-1 bento-card p-8 flex flex-col items-center text-center animate__animated animate__zoomIn">
                <div class="w-24 h-24 bg-indigo-600 rounded-full flex items-center justify-center text-white text-3xl font-bold mb-4 shadow-lg shadow-indigo-200">
                    <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                </div>
                <h2 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($user['full_name']) ?></h2>
                <p class="text-gray-500 text-sm mb-6"><?= htmlspecialchars($user['email']) ?></p>
                <div class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                    Tier 3 Verified
                </div>
                <hr class="w-full my-6 border-gray-100">
                <div class="w-full text-left space-y-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Account No.</span>
                        <span class="font-mono text-gray-900">0092837411</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Joined</span>
                        <span class="text-gray-900"><?= date('M Y', strtotime($user['created_at'])) ?></span>
                    </div>
                </div>
            </div>

            <!-- Edit Information -->
            <div class="md:col-span-2 bento-card p-8 animate__animated animate__fadeInUp">
                <h3 class="text-lg font-bold text-gray-800 mb-6">Personal Details</h3>
                <form action="update_profile.php" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Full Name</label>
                            <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" class="input-field">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Email Address</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="input-field" readonly>
                        </div>
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-800 pt-4 mb-2">Security</h3>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">New Password (Leave blank to keep current)</label>
                        <input type="password" name="new_password" placeholder="••••••••" class="input-field">
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="bg-gray-900 text-white px-8 py-3 rounded-xl font-bold hover:bg-black transition shadow-lg shadow-gray-200">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Security Features Grid -->
            <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-3 gap-6 animate__animated animate__fadeInUp animate__delay-1s">
                <div class="bento-card p-6 flex items-center gap-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-2xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">2FA Security</p>
                        <p class="text-xs text-gray-400">Enabled</p>
                    </div>
                </div>
                
                <div class="bento-card p-6 flex items-center gap-4">
                    <div class="p-3 bg-purple-50 text-purple-600 rounded-2xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">Login Alerts</p>
                        <p class="text-xs text-gray-400">Active via Email</p>
                    </div>
                </div>

                <div class="bento-card p-6 flex items-center gap-4">
                    <div class="p-3 bg-red-50 text-red-600 rounded-2xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </div>
                    <a href="logout.php" class="font-bold text-red-600">Terminate Session</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>