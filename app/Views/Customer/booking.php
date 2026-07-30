<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Pad - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                        'steel-blue': '#4682B4',
                        'accent-hover': '#5a9fd4'
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-frozen-lake to-bright-snow min-h-screen">
    
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-bright-snow shadow-lg z-40">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=200&h=200&fit=crop" alt="Vista Living Logo" class="w-full h-full object-contain">
                    </div>
                    <h1 class="text-xl font-bold bg-gradient-to-br from-steel-blue to-aqua bg-clip-text text-transparent">Vista Living</h1>
                </div>
                
                <div class="flex items-center space-x-6">
                    <a href="<?= site_url('customer/home') ?>" class="text-steel-blue hover:text-aqua font-medium">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Home
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 pt-24 pb-12">
        <div class="max-w-3xl mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-steel-blue mb-2">Book Your Pad</h1>
                <p class="text-ash-grey">Fill in the details below to submit your booking request</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg" role="alert">
                    <p class="font-bold">Error</p>
                    <p><?= session()->getFlashdata('error') ?></p>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg" role="alert">
                    <p class="font-bold">Please correct the following errors:</p>
                    <ul class="list-disc list-inside mt-2">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-2xl shadow-2xl p-8">
                <form action="<?= site_url('tenants/booking/submit') ?>" method="post" class="space-y-6">
                    <?= csrf_field() ?>

                    <!-- Pad Selection -->
                    <div>
                        <label for="pad_id" class="block text-steel-blue font-semibold mb-2">
                            <i class="fas fa-building mr-2"></i>Select Pad
                        </label>
                        <select name="pad_id" id="pad_id" required 
                                class="w-full px-4 py-3 border-2 border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none transition">
                            <option value="">Choose a pad...</option>
                            <option value="A1" <?= (old('pad_id') ?? $padId ?? '') == 'A1' ? 'selected' : '' ?>>Pad A1 - ₱2,500/month (Good for 2)</option>
                            <option value="A2" <?= (old('pad_id') ?? $padId ?? '') == 'A2' ? 'selected' : '' ?>>Pad A2 - ₱1,800/month (Good for 1-2)</option>
                            <option value="B1" <?= (old('pad_id') ?? $padId ?? '') == 'B1' ? 'selected' : '' ?>>Pad B1 - ₱4,200/month (Good for 4-5)</option>
                            <option value="B2" <?= (old('pad_id') ?? $padId ?? '') == 'B2' ? 'selected' : '' ?>>Pad B2 - ₱2,200/month (Good for 2-3)</option>
                            <option value="C1" <?= (old('pad_id') ?? $padId ?? '') == 'C1' ? 'selected' : '' ?>>Pad C1 - ₱1,200/month (Good for 1)</option>
                            <option value="C2" <?= (old('pad_id') ?? $padId ?? '') == 'C2' ? 'selected' : '' ?>>Pad C2 - ₱3,500/month (Good for 3-4)</option>
                            <option value="D1" <?= (old('pad_id') ?? $padId ?? '') == 'D1' ? 'selected' : '' ?>>Pad D1 - ₱1,900/month (Good for 1-2)</option>
                            <option value="D2" <?= (old('pad_id') ?? $padId ?? '') == 'D2' ? 'selected' : '' ?>>Pad D2 - ₱2,800/month (Good for 4)</option>
                            <option value="E1" <?= (old('pad_id') ?? $padId ?? '') == 'E1' ? 'selected' : '' ?>>Pad E1 - ₱3,200/month (Good for 3)</option>
                            <option value="E2" <?= (old('pad_id') ?? $padId ?? '') == 'E2' ? 'selected' : '' ?>>Pad E2 - ₱2,600/month (Good for 2-3)</option>
                        </select>
                    </div>

                    <!-- Personal Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="tenant_name" class="block text-steel-blue font-semibold mb-2">
                                <i class="fas fa-user mr-2"></i>Full Name
                            </label>
                            <input type="text" name="tenant_name" id="tenant_name" required 
                                   value="<?= old('tenant_name') ?>"
                                   placeholder="John Doe"
                                   class="w-full px-4 py-3 border-2 border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none transition">
                        </div>

                        <div>
                            <label for="tenant_phone" class="block text-steel-blue font-semibold mb-2">
                                <i class="fas fa-phone mr-2"></i>Phone Number
                            </label>
                            <input type="tel" name="tenant_phone" id="tenant_phone" required 
                                   value="<?= old('tenant_phone') ?>"
                                   placeholder="+1 (555) 123-4567"
                                   class="w-full px-4 py-3 border-2 border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label for="tenant_email" class="block text-steel-blue font-semibold mb-2">
                            <i class="fas fa-envelope mr-2"></i>Email Address
                        </label>
                        <input type="email" name="tenant_email" id="tenant_email" required 
                               value="<?= old('tenant_email') ?>"
                               placeholder="john.doe@example.com"
                               class="w-full px-4 py-3 border-2 border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none transition">
                    </div>

                    <!-- Booking Details -->
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="duration_months" class="block text-steel-blue font-semibold mb-2">
                                <i class="fas fa-clock mr-2"></i>Duration (Months)
                            </label>
                            <input type="number" name="duration_months" id="duration_months" required 
                                   value="<?= old('duration_months') ?? 6 ?>"
                                   min="6" max="12"
                                   class="w-full px-4 py-3 border-2 border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none transition">
                            <p class="text-sm text-gray-600 mt-1"><i class="fas fa-info-circle mr-1"></i>Minimum: 6 months, Maximum: 12 months</p>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-4 pt-4">
                        <button type="submit" 
                                class="flex-1 bg-gradient-to-r from-steel-blue to-aqua text-white py-4 px-6 rounded-lg font-semibold text-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-paper-plane mr-2"></i>Submit Booking
                        </button>
                        <a href="<?= site_url('tenants/pads') ?>" 
                           class="flex-1 text-center border-2 border-steel-blue text-steel-blue py-4 px-6 rounded-lg font-semibold text-lg hover:bg-steel-blue hover:text-white transition-all duration-300">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>

            <!-- Information Box -->
            <div class="mt-8 bg-gradient-to-r from-steel-blue to-aqua rounded-2xl p-6 text-white">
                <h3 class="font-bold text-xl mb-3">
                    <i class="fas fa-info-circle mr-2"></i>Booking Process
                </h3>
                <ul class="space-y-2">
                    <li><i class="fas fa-check mr-2"></i>Submit your booking request with accurate information</li>
                    <li><i class="fas fa-check mr-2"></i>Our admin team will review your request within 24-48 hours</li>
                    <li><i class="fas fa-check mr-2"></i>You'll receive an email notification once approved or rejected</li>
                    <li><i class="fas fa-check mr-2"></i>Check "My Bookings" page to track your booking status</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-black text-bright-snow py-8">
        <div class="container mx-auto px-4 text-center">
            <p class="text-sm opacity-75">&copy; 2024 Vista Living. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
