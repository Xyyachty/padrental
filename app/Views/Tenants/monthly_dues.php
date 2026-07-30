<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Dues - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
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
<body class="bg-gradient-to-br from-frozen-lake via-white to-pear min-h-screen">
    
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-steel-blue rounded-full flex items-center justify-center">
                        <i class="fas fa-building text-white"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-steel-blue">Vista Living</h1>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="<?= base_url('customer/mybookings') ?>" class="text-steel-blue hover:text-aqua">
                        <i class="fas fa-calendar-alt mr-2"></i>My Bookings
                    </a>
                    <a href="<?= base_url('customer/home') ?>" class="text-steel-blue hover:text-aqua">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            
            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-money-bill-wave text-3xl text-green-600"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-steel-blue">Monthly Dues</h1>
                        <p class="text-ash-grey">View your payment history and upcoming dues</p>
                    </div>
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <i class="fas fa-home text-3xl text-blue-500"></i>
                    </div>
                    <p class="text-sm text-ash-grey mb-1">Your Pad</p>
                    <p class="text-2xl font-bold text-steel-blue"><?= $booking['pad_id'] ?? 'No Active Rental' ?></p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <i class="fas fa-dollar-sign text-3xl text-green-500"></i>
                    </div>
                    <p class="text-sm text-ash-grey mb-1">Monthly Rent</p>
                    <p class="text-2xl font-bold text-green-600">₱<?= number_format($monthly_rent ?? 0, 2) ?></p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <i class="fas fa-calendar-alt text-3xl text-orange-500"></i>
                        <span class="bg-<?= ($booking['last_payment_date'] ?? false) ? 'green' : 'orange' ?>-100 text-<?= ($booking['last_payment_date'] ?? false) ? 'green' : 'orange' ?>-700 px-3 py-1 rounded-full text-sm font-semibold">
                            <?= ($booking['last_payment_date'] ?? false) ? 'Paid' : 'Pending' ?>
                        </span>
                    </div>
                    <p class="text-sm text-ash-grey mb-1">Last Payment</p>
                    <p class="text-lg font-bold text-steel-blue"><?= ($booking['last_payment_date'] ?? false) ? date('M d, Y', strtotime($booking['last_payment_date'])) : 'No payment yet' ?></p>
                </div>
            </div>

            <?php if ($booking): ?>
            <!-- Current Payment Status -->
            <div class="bg-gradient-to-r from-blue-50 to-green-50 rounded-2xl shadow-xl p-8 mb-8 border-2 border-blue-200">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 bg-blue-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-receipt text-2xl text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-steel-blue">Monthly Rent Payment</h2>
                            <p class="text-ash-grey">
                                Rental Period: <?= date('M d, Y', strtotime($booking['rent_start_date'])) ?> - <?= date('M d, Y', strtotime($booking['rent_end_date'])) ?>
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-ash-grey mb-1">Next Due Date</p>
                        <p class="text-lg font-bold text-orange-600">
                            <?php 
                            // Calculate next due date based on move-in date or last payment
                            if ($booking['last_payment_date']) {
                                // Next payment is 1 month from last payment
                                $nextDue = date('M d, Y', strtotime($booking['last_payment_date'] . ' +1 month'));
                            } else {
                                // If advance payment was made during booking, next due is 1 month from move-in date
                                if ($has_advance_payment) {
                                    $nextDue = date('M d, Y', strtotime($booking['rent_start_date'] . ' +1 month'));
                                } else {
                                    // No payment yet, due on move-in date
                                    $nextDue = date('M d, Y', strtotime($booking['rent_start_date']));
                                }
                            }
                            echo $nextDue;
                            ?>
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-md">
                    <!-- Payment Breakdown -->
                    <div class="space-y-4">
                        <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                            <span class="text-steel-blue font-semibold">
                                <i class="fas fa-home mr-2 text-blue-500"></i>Monthly Rent (Pad <?= $booking['pad_id'] ?>)
                            </span>
                            <span class="text-xl font-bold text-steel-blue">₱<?= number_format($monthly_rent, 2) ?></span>
                        </div>
                        
                        <div class="flex justify-between items-center pt-3 bg-green-50 p-4 rounded-lg">
                            <span class="text-lg font-bold text-steel-blue">
                                <i class="fas fa-calculator mr-2 text-orange-500"></i>Amount Due
                            </span>
                            <span class="text-3xl font-bold text-green-600">₱<?= number_format($amount_due, 2) ?></span>
                        </div>
                    </div>
                    
                    <!-- Security Deposit Info -->
                    <div class="mt-6 bg-blue-50 rounded-lg p-4 border-l-4 border-blue-500">
                        <p class="text-sm text-steel-blue mb-2">
                            <i class="fas fa-shield-alt mr-2"></i>
                            <strong>Security Deposit:</strong> ₱<?= number_format($deposit_amount, 2) ?>
                        </p>
                        <p class="text-xs text-ash-grey">
                            This is your refundable security deposit, paid during booking. This is separate from your monthly rent and will be returned to you when you move out (subject to property inspection).
                        </p>
                    </div>
                    
                    <?php if ($has_advance_payment): ?>
                    <div class="mt-4 bg-green-50 rounded-lg p-4 border-l-4 border-green-500">
                        <p class="text-sm text-green-800">
                            <i class="fas fa-check-circle mr-2"></i>
                            <strong>Advance Payment:</strong> Your first month's rent (₱<?= number_format($monthly_rent, 2) ?>) was paid during booking.
                        </p>
                    </div>
                    <?php endif; ?>
                    
                    <div class="mt-4 bg-yellow-50 rounded-lg p-4">
                        <p class="text-sm text-steel-blue">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Payment Schedule:</strong> Monthly rent is due on the 1st of each month. Please ensure timely payment to avoid late charges.
                        </p>
                    </div>
                    
                    <!-- Online Payment Button -->
                    <div class="mt-6">
                        <button onclick="openPaymentModal()" class="w-full bg-gradient-to-r from-green-500 to-blue-500 text-white py-4 px-6 rounded-lg font-bold text-lg hover:from-green-600 hover:to-blue-600 transition transform hover:scale-105 shadow-lg">
                            <i class="fas fa-credit-card mr-2"></i>Pay Online Now
                        </button>
                    </div>
                </div>
            </div>

            <!-- Payment History -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h2 class="text-2xl font-bold text-steel-blue mb-6">
                    <i class="fas fa-history mr-2"></i>Payment History
                </h2>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-frozen-lake">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-steel-blue">Description</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-steel-blue">Amount</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-steel-blue">Payment Date</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-steel-blue">Method</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-steel-blue">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if ($booking['amount_paid'] > 0): ?>
                            <!-- Security Deposit Payment -->
                            <tr class="hover:bg-frozen-lake transition">
                                <td class="px-6 py-4 text-steel-blue">
                                    <div class="font-semibold">Security Deposit</div>
                                    <div class="text-sm text-ash-grey">Refundable deposit for Pad <?= $booking['pad_id'] ?></div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-blue-600">₱<?= number_format($booking['deposit_amount'], 2) ?></td>
                                <td class="px-6 py-4 text-ash-grey"><?= date('M d, Y', strtotime($booking['created_at'])) ?></td>
                                <td class="px-6 py-4 text-ash-grey">
                                    <span class="capitalize"><?= ucfirst($booking['payment_method'] ?? 'N/A') ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                                        <i class="fas fa-shield-alt mr-1"></i>Held
                                    </span>
                                </td>
                            </tr>
                            
                            <!-- 1st Month Rent -->
                            <tr class="hover:bg-frozen-lake transition">
                                <td class="px-6 py-4 text-steel-blue">
                                    <div class="font-semibold">1st Month Rent</div>
                                    <div class="text-sm text-ash-grey">Payment for <?= date('M d', strtotime($booking['rent_start_date'])) ?> - <?= date('M d, Y', strtotime($booking['rent_start_date'] . ' +1 month')) ?></div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-green-600">₱<?= number_format($booking['monthly_rent'], 2) ?></td>
                                <td class="px-6 py-4 text-ash-grey"><?= date('M d, Y', strtotime($booking['created_at'])) ?></td>
                                <td class="px-6 py-4 text-ash-grey">
                                    <span class="capitalize"><?= ucfirst($booking['payment_method'] ?? 'N/A') ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                        <i class="fas fa-check-circle mr-1"></i>Paid
                                    </span>
                                </td>
                            </tr>
                            
                            <!-- Total Initial Payment -->
                            <tr class="bg-gray-50 font-semibold">
                                <td class="px-6 py-4 text-steel-blue">
                                    <div class="font-bold">Total Initial Payment</div>
                                    <div class="text-sm text-ash-grey font-normal">Deposit + 1st Month</div>
                                </td>
                                <td class="px-6 py-4 font-bold text-steel-blue">₱<?= number_format($booking['deposit_amount'] + $booking['monthly_rent'], 2) ?></td>
                                <td class="px-6 py-4 text-ash-grey"><?= date('M d, Y', strtotime($booking['created_at'])) ?></td>
                                <td class="px-6 py-4" colspan="2"></td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php if ($booking['last_payment_date'] && $booking['last_payment_date'] > $booking['created_at']): ?>
                            <!-- Subsequent Monthly Payments -->
                            <tr class="hover:bg-frozen-lake transition">
                                <td class="px-6 py-4 text-steel-blue">
                                    <div class="font-semibold">Monthly Rent - <?= date('F Y', strtotime($booking['last_payment_date'])) ?></div>
                                    <div class="text-sm text-ash-grey">Regular monthly payment for Pad <?= $booking['pad_id'] ?></div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-green-600">₱<?= number_format($monthly_rent, 2) ?></td>
                                <td class="px-6 py-4 text-ash-grey"><?= date('M d, Y', strtotime($booking['last_payment_date'])) ?></td>
                                <td class="px-6 py-4 text-ash-grey">
                                    <span class="capitalize"><?= ucfirst($booking['payment_method'] ?? 'N/A') ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                        <i class="fas fa-check-circle mr-1"></i>Paid
                                    </span>
                                </td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php if (!$booking['last_payment_date'] && !($booking['amount_paid'] > 0)): ?>
                            <tr class="hover:bg-frozen-lake transition">
                                <td colspan="5" class="px-6 py-8 text-center text-ash-grey">
                                    <i class="fas fa-info-circle mr-2"></i>No payment records yet
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <?php else: ?>
            <!-- No Active Booking -->
            <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                <i class="fas fa-home text-6xl text-ash-grey mb-4"></i>
                <h2 class="text-2xl font-bold text-steel-blue mb-2">No Active Rental</h2>
                <p class="text-ash-grey mb-6">You don't have any approved booking yet.</p>
                <a href="<?= base_url('customer/pads') ?>" class="inline-block bg-gradient-to-r from-steel-blue to-aqua text-white py-3 px-8 rounded-lg font-semibold hover:shadow-lg transition">
                    <i class="fas fa-search mr-2"></i>Browse Available Pads
                </a>
            </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="<?= base_url('customer/home') ?>" class="bg-steel-blue text-white py-3 px-6 rounded-lg font-semibold hover:bg-opacity-90 transition text-center">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Home
                </a>
                <a href="<?= base_url('customer/mybookings') ?>" class="bg-blue-500 text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-600 transition text-center">
                    <i class="fas fa-calendar-alt mr-2"></i>My Bookings
                </a>
                <a href="<?= base_url('tenants/report-concern') ?>" class="bg-orange-500 text-white py-3 px-6 rounded-lg font-semibold hover:bg-orange-600 transition text-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>Report Concern
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-steel-blue text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>© 2026 Vista Living. All rights reserved.</p>
        </div>
    </footer>

    <!-- Payment Modal -->
    <div id="paymentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-green-500 to-blue-500 text-white p-6 rounded-t-2xl">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold">
                        <i class="fas fa-credit-card mr-2"></i>Online Payment
                    </h2>
                    <button onclick="closePaymentModal()" class="text-white hover:text-gray-200 text-2xl">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <p class="mt-2 text-green-100">Choose your preferred payment method</p>
            </div>

            <div class="p-6">
                <!-- Payment Amount Summary -->
                <div class="bg-blue-50 rounded-xl p-6 mb-6 border-2 border-blue-200">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-semibold text-steel-blue">Amount to Pay:</span>
                        <span class="text-3xl font-bold text-green-600">₱<?= number_format($amount_due ?? 0, 2) ?></span>
                    </div>
                    <p class="text-sm text-ash-grey mt-2">Payment for March 2026</p>
                </div>

                <!-- Payment Methods -->
                <h3 class="text-xl font-bold text-steel-blue mb-4">Select Payment Method</h3>
                
                <div class="space-y-4">
                    <!-- GCash -->
                    <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-blue-500 hover:shadow-lg transition cursor-pointer" onclick="selectPayment('gcash')">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-16 h-16 bg-blue-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-mobile-alt text-2xl text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-steel-blue text-lg">GCash</h4>
                                    <p class="text-sm text-ash-grey">Pay via GCash mobile wallet</p>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </div>
                    </div>

                    <!-- PayMaya -->
                    <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-green-500 hover:shadow-lg transition cursor-pointer" onclick="selectPayment('paymaya')">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-wallet text-2xl text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-steel-blue text-lg">PayMaya</h4>
                                    <p class="text-sm text-ash-grey">Pay via PayMaya digital wallet</p>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </div>
                    </div>
                </div>

                <div class="mt-6 bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-shield-alt mr-2"></i>
                        <strong>Secure Payment:</strong> All transactions are encrypted and secure. You will be redirected to the payment gateway.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openPaymentModal() {
            document.getElementById('paymentModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function selectPayment(method) {
            const amount = <?= $amount_due ?? 0 ?>;
            const methodNames = {
                'gcash': 'GCash',
                'paymaya': 'PayMaya'
            };

            // Show confirmation
            if (confirm(`Proceed with payment of ₱${amount.toFixed(2)} via ${methodNames[method]}?\n\nYou will be redirected to the payment gateway.`)) {
                // Here you would integrate with actual payment gateway
                // For now, we'll show a success message
                alert(`Payment gateway integration for ${methodNames[method]} will be configured by the administrator.\n\nFor now, please contact the admin to complete your payment.`);
                closePaymentModal();
                
                // TODO: Integrate with actual payment APIs:
                // - GCash API
                // - PayMaya API
            }
        }

        // Close modal when clicking outside
        document.getElementById('paymentModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePaymentModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePaymentModal();
            }
        });
    </script>
</body>
</html>
