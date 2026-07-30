<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista Living - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'bright-snow': '#FFFFFF',
                        'ash-grey': '#B2BEB5',
                        'pear': '#D1E7DD',
                        'aqua': '#00FFFF',
                        'frozen-lake': '#E0F7FA',
                        'steel-blue': '#4682B4'
                    },
                    animation: {
                        'float': 'float 3s ease-in-out infinite',
                        'slide-up': 'slideUp 0.5s ease-out'
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' }
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        html {
            scroll-behavior: smooth;
        }
        
        body {
            opacity: 0;
            animation: fadeIn 0.6s ease-in forwards;
            font-family: 'Poppins', sans-serif;
        }
        
        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }
        
        a, button {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .nav-link {
            position: relative;
            transition: color 0.3s ease, transform 0.3s ease;
        }
        .nav-link:hover {
            transform: translateY(-2px);
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #00FFFF;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        
        .login-bg {
            background: linear-gradient(135deg, rgba(70, 130, 180, 0.1) 0%, rgba(0, 255, 255, 0.1) 100%);
        }
    </style>
</head>
<body class="font-sans">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-bright-snow shadow-lg z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="<?= base_url('Images/LOGO_PAD_RENTAL.jpg') ?>" alt="Vista Living Logo" class="w-full h-full object-cover">
                    </div>
                    <h1 class="text-xl font-bold bg-gradient-to-br from-steel-blue to-aqua bg-clip-text text-transparent" style="font-family: 'Poppins', sans-serif;">Vista Living</h1>
                </div>
                
                <div class="flex items-center space-x-6">
                    <div class="hidden md:flex space-x-6">
                        <a href="<?= base_url('/') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Home</a>
                        <a href="<?= base_url('/#pad') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Features</a>
                        <a href="<?= base_url('/#about') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">About</a>
                        <a href="<?= base_url('/#contact') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Contact</a>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <a href="<?= base_url('login') ?>" class="text-steel-blue hover:text-aqua font-medium">
                            Login
                        </a>
                        <a href="<?= base_url('signup') ?>" class="bg-gradient-to-r from-steel-blue to-aqua text-white px-6 py-2 rounded-full font-semibold hover:shadow-lg transition inline-block">
                            Sign Up
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <div class="pt-20 min-h-screen login-bg flex items-center justify-center px-4 py-12">
        <div class="container mx-auto max-w-6xl">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <!-- Left Side: Branding -->
                <div class="hidden md:block animate-slide-up">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?q=80&w=1974&auto=format&fit=crop" 
                             alt="Vista Living Property" 
                             class="w-full h-[600px] object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-transparent flex items-end">
                            <div class="p-8 text-white">
                                <h2 class="text-4xl font-bold mb-2" style="font-family: 'Poppins', sans-serif; text-shadow: 2px 2px 8px rgba(0,0,0,0.7);">
                                    Welcome to <span class="text-aqua">Vista Living</span>
                                </h2>
                                <p class="text-lg opacity-90" style="text-shadow: 2px 2px 6px rgba(0,0,0,0.7);">
                                    Your next home is just a click away.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Login Form -->
                <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12 animate-slide-up" style="animation-delay: 0.2s">
                    <div class="mb-8">
                        <h2 class="text-3xl md:text-4xl font-bold text-steel-blue mb-2" style="font-family: 'Poppins', sans-serif;">
                            Welcome Back
                        </h2>
                        <p class="text-ash-grey">Please login to your account to continue.</p>
                    </div>
                    
                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded">
                            <p class="font-medium"><?= session()->getFlashdata('error') ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded">
                            <p class="font-medium"><?= session()->getFlashdata('success') ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?= base_url('auth/login') ?>" method="POST" class="space-y-6">
                        <?php if(isset($redirect) && !empty($redirect)): ?>
                            <input type="hidden" name="redirect" value="<?= esc($redirect) ?>">
                        <?php endif; ?>
                        
                        <div>
                            <label for="email" class="block text-steel-blue font-medium mb-2">Email Address</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   placeholder="you@example.com" 
                                   required
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-aqua focus:ring-2 focus:ring-aqua/20 transition outline-none">
                        </div>

                        <div>
                            <label for="password" class="block text-steel-blue font-medium mb-2">Password</label>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Enter your password" 
                                   required
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-aqua focus:ring-2 focus:ring-aqua/20 transition outline-none">
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" 
                                       id="remember" 
                                       name="remember"
                                       class="w-4 h-4 text-aqua border-gray-300 rounded focus:ring-aqua">
                                <span class="text-sm text-ash-grey">Remember me</span>
                            </label>
                            <a href="#" class="text-sm text-aqua hover:text-steel-blue font-medium transition">
                                Forgot password?
                            </a>
                        </div>

                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-steel-blue to-aqua text-white py-4 rounded-xl font-semibold text-lg hover:shadow-lg hover:scale-105 transition-all duration-300">
                            Login
                        </button>
                    </form>

                    <p class="text-center mt-8 text-ash-grey">
                        Don't have an account? 
                        <a href="<?= base_url('signup' . (isset($redirect) && !empty($redirect) ? '?redirect=' . esc($redirect) : '')) ?>" class="text-aqua hover:text-steel-blue font-semibold transition">
                            Sign up for free
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
