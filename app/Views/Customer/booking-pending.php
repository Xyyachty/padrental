<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Pending - Vista Living</title>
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
                    },
                    animation: {
                        'pulse-slow': 'pulse 3s ease-in-out infinite',
                        'fade-in': 'fadeIn 0.6s ease-out',
                        'slide-up': 'slideUp 0.5s ease-out'
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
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
        body {
            font-family: 'Poppins', sans-serif;
        }
        .status-badge {
            animation: pulse 2s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-frozen-lake via-white to-pear min-h-screen">
    <!-- Header -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-steel-blue rounded-full flex items-center justify-center">
                        <i class="fas fa-building text-white"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-steel-blue">Vista Living</h1>
                </div>
                <a href="<?= base_url('tenants/home') ?>" class="text-steel-blue hover:text-aqua transition">
                    <i class="fas fa-home mr-2"></i>Back to Home
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-4xl mx-auto">
            <!-- Success Header -->
            <?php 
            $bookingStatus = $booking['status'] ?? 'pending';
            $isApproved = ($bookingStatus === 'approved');
            $isRejected = ($bookingStatus === 'rejected');
            $isPaymentVerification = ($bookingStatus === 'payment_verification');
            $rejectionReason = trim((string)($booking['rejection_reason'] ?? ''));
            ?>
            <div class="text-center mb-8 animate-fade-in">
                <div class="inline-block p-6 bg-white rounded-full shadow-xl mb-4">
                    <?php if ($isApproved): ?>
                        <i class="fas fa-check-double text-6xl text-green-500"></i>
                    <?php elseif ($isRejected): ?>
                        <i class="fas fa-times-circle text-6xl text-red-500"></i>
                    <?php elseif ($isPaymentVerification): ?>
                        <i class="fas fa-receipt text-6xl text-blue-500"></i>
                    <?php else: ?>
                        <i class="fas fa-check-circle text-6xl text-green-500"></i>
                    <?php endif; ?>
                </div>
                <?php if ($isApproved): ?>
                    <h1 class="text-4xl font-bold text-green-600 mb-2">Booking Approved!</h1>
                    <p class="text-xl text-ash-grey">Your booking has been approved by the admin</p>
                <?php elseif ($isRejected): ?>
                    <h1 class="text-4xl font-bold text-red-600 mb-2">Booking Rejected</h1>
                    <p class="text-xl text-ash-grey">Your booking request was rejected by the admin</p>
                <?php elseif ($isPaymentVerification): ?>
                    <h1 class="text-4xl font-bold text-blue-600 mb-2">Payment Submitted!</h1>
                    <p class="text-xl text-ash-grey">Your payment is being verified by our admin</p>
                <?php else: ?>
                    <h1 class="text-4xl font-bold text-steel-blue mb-2">Booking Request Submitted!</h1>
                    <p class="text-xl text-ash-grey">Your booking is now pending admin approval</p>
                <?php endif; ?>
            </div>

            <!-- Status Card -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 mb-6 animate-slide-up">
                <div class="flex items-center justify-between mb-6 pb-4 border-b-2 border-gray-200">
                    <div>
                        <h2 class="text-2xl font-bold text-steel-blue">Booking Details</h2>
                        <p class="text-sm text-ash-grey">Reference #<?= isset($booking['id']) ? str_pad($booking['id'], 6, '0', STR_PAD_LEFT) : 'N/A' ?></p>
                    </div>
                    <?php if ($isApproved): ?>
                        <div class="status-badge bg-green-100 text-green-800 px-4 py-2 rounded-full flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span class="font-semibold">Approved</span>
                        </div>
                    <?php elseif ($isRejected): ?>
                        <div class="status-badge bg-red-100 text-red-800 px-4 py-2 rounded-full flex items-center">
                            <i class="fas fa-times-circle mr-2"></i>
                            <span class="font-semibold">Rejected</span>
                        </div>
                    <?php elseif ($isPaymentVerification): ?>
                        <div class="status-badge bg-blue-100 text-blue-800 px-4 py-2 rounded-full flex items-center">
                            <i class="fas fa-receipt mr-2"></i>
                            <span class="font-semibold">Payment Verification</span>
                        </div>
                    <?php else: ?>
                        <div class="status-badge bg-yellow-100 text-yellow-800 px-4 py-2 rounded-full flex items-center">
                            <i class="fas fa-clock mr-2"></i>
                            <span class="font-semibold">Pending Approval</span>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($isRejected): ?>
                <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-4 mb-6">
                    <h4 class="font-bold text-red-800 mb-1"><i class="fas fa-info-circle mr-2"></i>Rejection Details</h4>
                    <p class="text-sm text-red-700">
                        <?= esc($rejectionReason !== '' ? $rejectionReason : 'No specific reason was provided. You may submit a new booking request with updated details.') ?>
                    </p>
                </div>
                <?php endif; ?>

                <!-- Booking Information Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-frozen-lake bg-opacity-50 rounded-lg p-4">
                        <p class="text-sm text-ash-grey mb-1">Tenant Name</p>
                        <p class="text-lg font-semibold text-steel-blue"><?= esc($booking['tenant_name'] ?? 'N/A') ?></p>
                    </div>
                    
                    <div class="bg-frozen-lake bg-opacity-50 rounded-lg p-4">
                        <p class="text-sm text-ash-grey mb-1">Email Address</p>
                        <p class="text-lg font-semibold text-steel-blue"><?= esc($booking['tenant_email'] ?? 'N/A') ?></p>
                    </div>
                    
                    <div class="bg-frozen-lake bg-opacity-50 rounded-lg p-4">
                        <p class="text-sm text-ash-grey mb-1">Phone Number</p>
                        <p class="text-lg font-semibold text-steel-blue"><?= esc($booking['tenant_phone'] ?? 'N/A') ?></p>
                    </div>
                    
                    <div class="bg-frozen-lake bg-opacity-50 rounded-lg p-4">
                        <p class="text-sm text-ash-grey mb-1">Selected Pad</p>
                        <p class="text-lg font-semibold text-steel-blue">Pad <?= esc($booking['pad_id'] ?? 'N/A') ?></p>
                    </div>
                    
                    <div class="bg-frozen-lake bg-opacity-50 rounded-lg p-4">
                        <p class="text-sm text-ash-grey mb-1">Rent Start Date</p>
                        <p class="text-lg font-semibold text-steel-blue"><?= isset($booking['rent_start_date']) ? date('M d, Y', strtotime($booking['rent_start_date'])) : 'N/A' ?></p>
                    </div>
                    
                    <div class="bg-frozen-lake bg-opacity-50 rounded-lg p-4">
                        <p class="text-sm text-ash-grey mb-1">Rent End Date</p>
                        <p class="text-lg font-semibold text-steel-blue"><?= isset($booking['rent_end_date']) ? date('M d, Y', strtotime($booking['rent_end_date'])) : 'N/A' ?></p>
                    </div>
                    
                    <?php 
                    $isPayOnArrival = isset($booking['payment_method']) && $booking['payment_method'] === 'pay-arrival';
                    if ($isPayOnArrival): 
                        // For Pay on Arrival: Show only Amount to Pay
                        $monthlyRent = $booking['monthly_rent'] ?? 0;
                        $depositAmt = $booking['deposit_amount'] ?? 0;
                        $amountToPay = $monthlyRent + $depositAmt;
                    ?>
                    <div class="bg-yellow-50 border-2 border-yellow-400 rounded-lg p-4 col-span-2">
                        <p class="text-sm text-yellow-800 mb-1 font-semibold flex items-center">
                            <i class="fas fa-hand-holding-usd mr-2"></i>Amount to Pay on Arrival
                        </p>
                        <p class="text-2xl font-bold text-yellow-700">₱<?= number_format($amountToPay, 2) ?></p>
                        <p class="text-xs text-yellow-600 mt-1">Payment required upon arrival</p>
                    </div>
                    <?php else: 
                        // For E-wallet: Show breakdown
                    ?>
                    <div class="bg-frozen-lake bg-opacity-50 rounded-lg p-4">
                        <p class="text-sm text-ash-grey mb-1">Amount Payment</p>
                        <p class="text-lg font-semibold text-green-600">₱<?= isset($booking['amount_paid']) ? number_format($booking['amount_paid'], 2) : (isset($booking['monthly_rent']) ? number_format($booking['monthly_rent'], 2) : '0.00') ?></p>
                    </div>
                    
                    <div class="bg-frozen-lake bg-opacity-50 rounded-lg p-4">
                        <p class="text-sm text-ash-grey mb-1">Deposit</p>
                        <p class="text-lg font-semibold text-blue-600">₱<?= isset($booking['deposit_amount']) ? number_format($booking['deposit_amount'], 2) : '0.00' ?></p>
                    </div>
                    
                    <div class="bg-frozen-lake bg-opacity-50 rounded-lg p-4">
                        <p class="text-sm text-ash-grey mb-1">Total Amount</p>
                        <?php 
                        $amountPaid = $booking['amount_paid'] ?? $booking['monthly_rent'] ?? 0;
                        $deposit = $booking['deposit_amount'] ?? 0;
                        $total = $amountPaid + $deposit;
                        ?>
                        <p class="text-lg font-bold text-steel-blue">₱<?= number_format($total, 2) ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <div class="bg-frozen-lake bg-opacity-50 rounded-lg p-4">
                        <p class="text-sm text-ash-grey mb-1">Payment Method</p>
                        <p class="text-lg font-semibold text-steel-blue">
                            <?php
                            $paymentMethod = $booking['payment_method'] ?? 'N/A';
                            if ($paymentMethod === 'gcash') echo 'GCash';
                            elseif ($paymentMethod === 'paymaya') echo 'PayMaya';
                            elseif ($paymentMethod === 'pay-arrival') echo 'Pay on Arrival';
                            else echo ucfirst($paymentMethod);
                            ?>
                        </p>
                    </div>
                </div>

                <!-- Submitted Date -->
                <div class="bg-pear bg-opacity-30 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-ash-grey">Submitted On</p>
                            <p class="text-lg font-semibold text-steel-blue"><?= isset($booking['created_at']) ? date('F d, Y \a\t h:i A', strtotime($booking['created_at'])) : 'N/A' ?></p>
                        </div>
                        <i class="fas fa-calendar-check text-3xl text-aqua"></i>
                    </div>
                </div>
            </div>

            <!-- Pay on Arrival Warning -->
            <?php if (isset($booking['payment_method']) && $booking['payment_method'] === 'pay-arrival' && !$isApproved): ?>
            <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-6 mb-6 animate-slide-up" style="animation-delay: 0.15s;">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle text-red-600 text-2xl mr-4 mt-1"></i>
                    <div>
                        <h3 class="text-xl font-bold text-red-800 mb-2">
                            <i class="fas fa-clock mr-2"></i>Payment on Arrival Required
                        </h3>
                        <p class="text-red-700 mb-3">
                            <strong>Important:</strong> You must <strong>arrive and pay within the day</strong> of your booking date. 
                        </p>
                        <div class="bg-white bg-opacity-60 rounded-lg p-3 mb-2">
                            <p class="text-sm text-red-800">
                                <i class="fas fa-money-bill-wave mr-2"></i>
                                <strong>Amount to Pay on Arrival:</strong> 
                                <?php 
                                $monthlyRent = $booking['monthly_rent'] ?? 0;
                                $depositAmt = $booking['deposit_amount'] ?? 0;
                                $totalToPay = $monthlyRent + $depositAmt;
                                ?>
                                ₱<?= number_format($totalToPay, 2) ?>
                            </p>
                        </div>
                        <p class="text-sm text-red-600">
                            <i class="fas fa-times-circle mr-1"></i> 
                            Failure to arrive and pay within the booking day will result in <strong>automatic rejection</strong> of your booking.
                        </p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- What's Next Section -->
            <?php if ($isApproved): ?>
            <div class="bg-green-50 border-2 border-green-400 rounded-2xl shadow-xl p-8 mb-6 animate-slide-up" style="animation-delay: 0.2s;">
                <h3 class="text-2xl font-bold text-green-700 mb-6 flex items-center">
                    <i class="fas fa-check-double mr-3"></i>
                    Booking Approved - Next Steps
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0 mr-4 mt-1">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-green-800 mb-1">Your booking has been approved!</h4>
                            <p class="text-green-700">The admin has reviewed and approved your booking request.</p>
                        </div>
                    </div>
                    
                    <?php if (isset($booking['payment_method']) && $booking['payment_method'] === 'pay-arrival'): ?>
                    <div class="flex items-start bg-yellow-50 p-4 rounded-lg border-2 border-yellow-400">
                        <div class="bg-yellow-500 text-white rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0 mr-4 mt-1">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-yellow-800 mb-1">Payment Required on Arrival</h4>
                            <p class="text-yellow-700 mb-2">Please arrive and pay <strong>₱<?= number_format(($booking['monthly_rent'] ?? 0) + ($booking['deposit_amount'] ?? 0), 2) ?></strong> in cash at the property.</p>
                            <p class="text-sm text-yellow-600">Visit your bookings page to see rental details and payment information.</p>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="flex items-start">
                        <div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0 mr-4 mt-1">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-green-800 mb-1">Payment Received</h4>
                            <p class="text-green-700">Your online payment has been confirmed and processed.</p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="flex items-start">
                        <div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0 mr-4 mt-1">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-green-800 mb-1">Access Your Bookings</h4>
                            <p class="text-green-700">Go to your bookings page to view detailed rental information, payment history, and manage your booking.</p>
                        </div>
                    </div>
                </div>
            </div>
            <?php elseif ($isRejected): ?>
            <div class="bg-red-50 border-2 border-red-300 rounded-2xl shadow-xl p-8 mb-6 animate-slide-up" style="animation-delay: 0.2s;">
                <h3 class="text-2xl font-bold text-red-700 mb-6 flex items-center">
                    <i class="fas fa-exclamation-triangle mr-3"></i>
                    Next Steps After Rejection
                </h3>

                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0 mr-4 mt-1">1</div>
                        <div>
                            <h4 class="font-semibold text-red-800 mb-1">Review the reason</h4>
                            <p class="text-red-700">Check the rejection details above and update your booking information accordingly.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0 mr-4 mt-1">2</div>
                        <div>
                            <h4 class="font-semibold text-red-800 mb-1">Submit a new request</h4>
                            <p class="text-red-700">You can submit a new booking request once your details or schedule are corrected.</p>
                        </div>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-6 animate-slide-up" style="animation-delay: 0.2s;">
                <h3 class="text-2xl font-bold text-steel-blue mb-6 flex items-center">
                    <i class="fas fa-info-circle mr-3 text-aqua"></i>
                    What Happens Next?
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="bg-steel-blue text-white rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0 mr-4 mt-1">
                            1
                        </div>
                        <div>
                            <h4 class="font-semibold text-steel-blue mb-1">Admin Review</h4>
                            <p class="text-ash-grey">Our admin team will review your booking request and verify availability of the selected pad.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-steel-blue text-white rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0 mr-4 mt-1">
                            2
                        </div>
                        <div>
                            <h4 class="font-semibold text-steel-blue mb-1">Contact Confirmation</h4>
                            <p class="text-ash-grey">You will receive an email or call within <strong>24 hours</strong> with the status of your booking.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-steel-blue text-white rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0 mr-4 mt-1">
                            3
                        </div>
                        <div>
                            <h4 class="font-semibold text-steel-blue mb-1">Final Confirmation</h4>
                            <p class="text-ash-grey">Once approved, you'll receive detailed instructions for move-in and payment completion if needed.</p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Important Notice -->
            <?php if (!$isApproved && !$isRejected): ?>
            <div class="bg-yellow-50 border-l-4 border-yellow-500 rounded-lg p-6 mb-6 animate-slide-up" style="animation-delay: 0.3s;">
                <div class="flex">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl mr-4"></i>
                    <div>
                        <h4 class="font-bold text-yellow-800 mb-2">Important Notice</h4>
                        <ul class="text-sm text-yellow-700 space-y-1">
                            <li>• Please check your email regularly for updates on your booking status</li>
                            <li>• Make sure your phone number is active and reachable</li>
                            <li>• Keep this reference number for future inquiries: <strong>#<?= isset($booking['id']) ? str_pad($booking['id'], 6, '0', STR_PAD_LEFT) : 'N/A' ?></strong></li>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="animate-slide-up space-y-4" style="animation-delay: 0.4s;">
                <?php if ($isApproved): ?>
                    <!-- My Bookings Button for Approved Bookings -->
                    <a href="<?= base_url('customer/mybookings') ?>" class="block w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-5 px-6 rounded-lg font-bold hover:shadow-2xl hover:scale-105 transition-all duration-300 text-center text-lg">
                        <i class="fas fa-calendar-alt mr-2"></i>View My Bookings
                    </a>
                    <p class="text-center text-sm text-ash-grey">
                        <i class="fas fa-info-circle mr-1"></i>
                        Access your bookings to view all your booking details and rental information
                    </p>
                <?php elseif ($isRejected): ?>
                    <a href="<?= base_url('customer/rents') ?>" class="block w-full bg-gradient-to-r from-red-500 to-red-600 text-white py-4 px-6 rounded-lg font-bold hover:shadow-xl transition-all duration-300 text-center">
                        <i class="fas fa-redo mr-2"></i>Submit New Booking Request
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('tenants/home') ?>" class="block w-full bg-gradient-to-r from-steel-blue to-aqua text-white py-4 px-6 rounded-lg font-bold hover:shadow-xl transition-all duration-300 text-center">
                        <i class="fas fa-home mr-2"></i>Back to Home
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-steel-blue text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="mb-2">Need help? Contact us at:</p>
            <div class="flex justify-center space-x-6">
                <a href="mailto:support@vistaliving.com" class="hover:text-aqua transition">
                    <i class="fas fa-envelope mr-2"></i>support@vistaliving.com
                </a>
                <a href="tel:+639123456789" class="hover:text-aqua transition">
                    <i class="fas fa-phone mr-2"></i>+63 912 345 6789
                </a>
            </div>
        </div>
    </footer>
</body>
</html>
