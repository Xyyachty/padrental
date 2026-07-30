<?php
// Test the rental schedule generation
require_once __DIR__ . '/vendor/autoload.php';

// Load CodeIgniter
$app = require_once __DIR__ . '/app/Config/Paths.php';
$paths = new Config\Paths();
require_once SYSTEMPATH . 'bootstrap.php';
$app = \CodeIgniter\Config\Services::codeigniter();
$app->initialize();

use App\Models\BookingModel;
use App\Models\RentalScheduleModel;

$bookingModel = new BookingModel();
$scheduleModel = new RentalScheduleModel();

// Find a booking to test with (get first pending booking)
$booking = $bookingModel->where('status', 'pending')->first();

if (!$booking) {
    echo "❌ No pending bookings found. Please create a booking first.\n";
    exit;
}

echo "🔍 Testing with Booking #" . $booking['id'] . "\n";
echo "📌 Tenant: " . $booking['tenant_name'] . "\n";
echo "📅 Start Date: " . $booking['rent_start_date'] . "\n";
echo "📅 End Date: " . $booking['rent_end_date'] . "\n";
echo "📊 Duration: " . $booking['duration_months'] . " months\n";
echo "💰 Monthly Rent: ₱" . number_format($booking['monthly_rent'], 2) . "\n\n";

// Generate schedules
echo "⏳ Generating rental schedules...\n";
$result = $scheduleModel->generateSchedules($booking);

if ($result) {
    echo "✅ Schedules generated successfully!\n\n";
    
    // Fetch and display generated schedules
    $schedules = $scheduleModel->getSchedulesByBooking($booking['id']);
    
    echo "📋 Generated Rental Schedules:\n";
    echo "+-------+-------------+-------------+----------+\n";
    echo "| Month | Due Date    | Amount      | Status   |\n";
    echo "+-------+-------------+-------------+----------+\n";
    
    foreach ($schedules as $schedule) {
        printf("| %-5d | %-11s | ₱%-10s | %-8s |\n",
            $schedule['month_number'],
            $schedule['due_date'],
            number_format($schedule['amount'], 2),
            $schedule['status']
        );
    }
    echo "+-------+-------------+-------------+----------+\n";
    echo "\n✨ Test completed successfully!\n";
} else {
    echo "❌ Failed to generate schedules\n";
}
?>
