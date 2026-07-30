<?php
// View all registered tenant PINs from JSON file
$pinsFile = __DIR__ . '/writable/data/pins.json';

echo "===========================================\n";
echo "TENANT PINS - JSON STORAGE\n";
echo "===========================================\n\n";

if (!file_exists($pinsFile)) {
    echo "✗ pins.json file not found!\n";
    echo "  File will be created when first PIN is registered.\n\n";
    exit;
}

$content = file_get_contents($pinsFile);
$pins = json_decode($content, true);

if (empty($pins)) {
    echo "✓ pins.json file exists but is empty.\n";
    echo "  No PINs have been registered yet.\n\n";
    echo "File location: $pinsFile\n\n";
    exit;
}

echo "✓ Found " . count($pins) . " registered PIN(s)\n\n";
echo "PIN Details:\n";
echo str_repeat("-", 100) . "\n";
printf("%-15s %-25s %-15s %-10s %-20s %-20s\n", 
    "Tenant ID", "Tenant Name", "Pad ID", "PIN", "Created At", "Updated At");
echo str_repeat("-", 100) . "\n";

foreach ($pins as $pin) {
    printf("%-15s %-25s %-15s %-10s %-20s %-20s\n",
        $pin['tenant_id'] ?? 'N/A',
        $pin['tenant_name'] ?? 'N/A',
        $pin['pad_id'] ?? 'N/A',
        $pin['pin'] ?? 'N/A',
        $pin['created_at'] ?? 'N/A',
        $pin['updated_at'] ?? 'N/A'
    );
}
echo str_repeat("-", 100) . "\n\n";

echo "File location: $pinsFile\n";
echo "Storage type: JSON (No Database)\n\n";

echo "✓ PINs are stored in JSON format and sent to Arduino\n";
echo "✓ Admin and Staff can register tenant PINs\n";
echo "✓ Each tenant can have one PIN which can be updated\n\n";
