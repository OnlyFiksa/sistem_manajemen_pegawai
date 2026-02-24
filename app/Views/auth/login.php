<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>GreenHR | Employee Login</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#7ee236',
                        'primary-dark': '#5ba826',
                        secondary: '#2c3925',
                    },
                    fontFamily: { Manrope: ['Manrope', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Manrope', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="bg-gray-50 antialiased h-screen w-full flex flex-col md:flex-row overflow-hidden">
    
    <div class="hidden md:flex md:w-1/2 lg:w-7/12 relative bg-secondary h-full overflow-hidden group">
        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-1000 group-hover:scale-110" 
             style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80');">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-secondary via-secondary/40 to-transparent"></div>
        
        <div class="relative z-10 flex flex-col justify-end h-full p-16 text-white">
            <div class="mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-5xl">eco</span>
                <span class="text-3xl font-extrabold tracking-tighter">GreenHR</span>
            </div>
            <h2 class="text-5xl font-extrabold mb-4 leading-tight">Empowering growth,<br>sustaining excellence.</h2>
            <p class="text-gray-300 text-lg max-w-md leading-relaxed">
                Unlock the full potential of your workforce with our next-gen management ecosystem.
            </p>
            <div class="flex gap-3 mt-10">
                <div class="h-1.5 w-12 bg-primary rounded-full"></div>
                <div class="h-1.5 w-3 bg-white/20 rounded-full"></div>
                <div class="h-1.5 w-3 bg-white/20 rounded-full"></div>
            </div>
        </div>
    </div>

    <div class="flex-1 flex flex-col h-full relative bg-white">
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary/10 rounded-full blur-[100px] -mr-48 -mt-48"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-primary/5 rounded-full blur-[80px] -ml-40 -mb-40"></div>
        
        <div class="flex-1 flex items-center justify-center p-8 z-10">
            <div class="w-full max-w-md space-y-8 glass-card p-10 rounded-3xl shadow-2xl border border-gray-100">
                
                <div class="text-center md:text-left">
                    <h1 class="text-3xl font-extrabold text-secondary tracking-tight">Welcome Back</h1>
                    <p class="text-gray-500 mt-2">Sign in to manage your workspace.</p>
                </div>

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="p-4 text-sm text-red-700 bg-red-50 border border-red-100 rounded-2xl flex items-center gap-3 animate-pulse">
                        <span class="material-symbols-outlined">error</span>
                        <p class="font-medium"><?= session()->getFlashdata('error') ?></p>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('auth/login') ?>" class="space-y-6" method="POST">
                    <?= csrf_field() ?>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-secondary mb-2">Email Address</label>
                            <div class="relative group">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-xl">mail</span>
                                </span>
                                <input name="email" type="email" required 
                                    class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-primary/20 focus:border-primary transition-all text-secondary font-medium placeholder:text-gray-400" 
                                    placeholder="Enter your email" />
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between mb-2">
                                <label class="text-sm font-bold text-secondary">Password</label>
                                <a href="#" class="text-xs font-bold text-primary-dark hover:underline">Forgot?</a>
                            </div>
                            <div class="relative group">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-xl">lock</span>
                                </span>
                                <input name="password" id="passwordInput" type="password" required 
                                    class="w-full pl-12 pr-12 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-primary/20 focus:border-primary transition-all text-secondary font-medium placeholder:text-gray-400" 
                                    placeholder="••••••••" />
                                
                                <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-secondary transition-colors">
                                    <span class="material-symbols-outlined text-xl">visibility_off</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" class="h-5 w-5 rounded-lg border-gray-300 text-primary focus:ring-primary/20 transition-all cursor-pointer" />
                            <span class="text-sm font-semibold text-gray-600 group-hover:text-secondary transition-colors">Remember me</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-4 px-6 bg-primary hover:bg-primary-dark text-secondary font-extrabold rounded-2xl shadow-lg shadow-primary/30 hover:shadow-primary/40 hover:-translate-y-1 transition-all duration-300">
                        Sign In to Account
                    </button>
                </form>

                <div class="pt-6 text-center border-t border-gray-50">
                    <p class="text-sm text-gray-500">
                        New to the team? <a href="#" class="font-bold text-primary-dark hover:underline">Contact HR Admin</a>
                    </p>
                </div>
            </div>
        </div>

        <div class="pb-8 text-center">
            <p class="text-xs text-gray-400 font-medium">© 2026 GreenHR Systems • v1.0.4</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePasswordBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('passwordInput');
            const iconSpan = togglePasswordBtn.querySelector('.material-symbols-outlined');

            togglePasswordBtn.addEventListener('click', function() {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                iconSpan.textContent = isPassword ? 'visibility' : 'visibility_off';
            });
        });
    </script>
</body>
</html>