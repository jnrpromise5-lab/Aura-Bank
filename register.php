<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Bank | Open Account</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background: radial-gradient(circle at top right, #4f46e5, #0f172a); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .glass-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .input-style { @apply w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition; }
    </style>
</head>
<body class="p-6">

    <div class="w-full max-w-lg animate__animated animate__fadeIn">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white tracking-tight">Aura Bank</h1>
            <p class="text-indigo-200 mt-2">Begin your premium financial journey</p>
        </div>

        <div class="glass-card p-10 rounded-[32px] shadow-2xl">
            <form action="register_process.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-xs font-semibold text-indigo-300 uppercase tracking-widest mb-2">Full Legal Name</label>
                    <input type="text" name="full_name" required placeholder="e.g. Johnathan Doe" class="input-style">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-indigo-300 uppercase tracking-widest mb-2">Email Address</label>
                    <input type="email" name="email" required placeholder="name@example.com" class="input-style">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-indigo-300 uppercase tracking-widest mb-2">Password</label>
                        <input type="password" name="password" required placeholder="••••••••" class="input-style">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-indigo-300 uppercase tracking-widest mb-2">Confirm</label>
                        <input type="password" name="confirm_password" required placeholder="••••••••" class="input-style">
                    </div>
                </div>

                <div class="flex items-start gap-3 py-2">
                    <input type="checkbox" required class="mt-1 accent-indigo-500">
                    <p class="text-[10px] text-indigo-200/70 leading-relaxed">
                        I agree to the Aura Bank Terms of Service and Privacy Policy, including electronic communication and data processing.
                    </p>
                </div>

                <button type="submit" class="w-full bg-white text-indigo-600 font-bold py-4 rounded-xl hover:bg-indigo-50 transition duration-300 shadow-xl">
                    Create Account
                </button>
            </form>

            <div class="mt-8 text-center border-t border-white/10 pt-6">
                <p class="text-sm text-indigo-200">Already have an account? <a href="login.php" class="text-white font-bold hover:underline">Sign In</a></p>
            </div>
        </div>
    </div>

</body>
</html>