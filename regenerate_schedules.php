<?php
/**
 * Regenerate rental schedules for existing approved bookings
 * Run this once after creating the rental_schedules table
 */

require_once 'vendor/autoload.php';

// Get the CodeIgniter instance
$app = \Config\Services::codeigniter();
$app->initialize();

// Load models
$bookingModel = new \App\Models\BookingModel();
$rentalScheduleModel = new \App\Models\RentalScheduleModel();

echo "<h2>Regenerating Rental Schedules</h2>\n";
echo "<pre>\n";

// Get all approved bookings
$approvedBookings = $bookingModel->where('status', 'approved')->findAll();

if (empty($approvedBookings)) {
    echo "No approved bookings found.\n";
    exit;
}

echo "Found " . count($approvedBookings) . " approved booking(s).\n\n";

foreach ($approvedBookings as $booking) {
    echo "Processing Booking #{$booking['id']} - {$booking['tenant_name']} ({$booking['pad_id']})\n";
    echo "  Duration: {$booking['duration_months']} months\n";
    echo "  Start: {$booking['rent_start_date']}\n";
    echo "  End: {$booking['rent_end_date']}\n";
    
    // Check if schedules already exist
    $existingSchedules = $rentalScheduleModel->where('booking_id', $booking['id'])->findAll();
    
    if (!empty($existingSchedules)) {
        echo "  ⚠️ Schedules already exist (" . count($existingSchedules) . " records). Skipping...\n\n";
        continue;
    }
    
    // Generate schedules
    try {
        $result = $rentalScheduleModel->generateSchedules($booking);
        if ($result) {
            $newSchedules = $rentalScheduleModel->where('booking_id', $booking['id'])->findAll();
            echo "  ✅ Generated " . count($newSchedules) . " payment schedules:\n";
            foreach ($newSchedules as $schedule) {
                echo "     - Month {$schedule['month_number']}: Due {$schedule['due_date']} (₱" . number_format($schedule['amount'], 2) . ")\n";
            }
        } else {
            echo "  ❌ Failed to generate schedules\n";
        }
    } catch (\Exception $e) {
        echo "  ❌ Error: " . $e->getMessage() . "\n";
    }
    
    echo "\n";
}

echo "\n✅ Schedule regeneration complete!\n";
echo "</pre>";
?>
