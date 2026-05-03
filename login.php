<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Bank | Secure Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body {
            background: radial-gradient(circle at top left, #4f46e5, #0f172a);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body>

    <div class="w-full max-w-md p-8 animate__animated animate__fadeIn">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-white tracking-tight">Aura Bank</h1>
            <p class="text-indigo-200 mt-2">Secure Institutional Access</p>
        </div>

        <div class="glass-card p-10 rounded-[32px] shadow-2xl">
            <?php if(isset($_GET['error'])): ?>
                <div class="bg-red-500/20 border border-red-500 text-red-200 text-sm p-3 rounded-lg mb-6 text-center">
                    Invalid email or password.
                </div>
            <?php endif; ?>

            <form action="login_process.php" method="POST" class="space-y-6">
                <div>
                    <label class="block text-xs font-semibold text-indigo-300 uppercase tracking-wider mb-2">Email Address</label>
                    <input type="email" name="email" required 
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-indigo-300 uppercase tracking-wider mb-2">Password</label>
                    <input type="password" name="password" required 
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                </div>

                <button type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 rounded-xl transition duration-300 shadow-lg shadow-indigo-500/30">
                    Sign In
                </button>
            </form>

            <div class="mt-8 text-center">
                <a href="#" class="text-sm text-indigo-300 hover:text-white transition">Forgot password?</a>
            </div>
        </div>
        
        <p class="text-center text-indigo-400/50 text-xs mt-8 font-medium">
            Protected by Aura Shield 256-bit Encryption
        </p>
    </div>

</body>
</html>