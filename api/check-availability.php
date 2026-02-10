<?php
/**
 * White Palace Events - Check Hall Availability API
 * Developer: Anees Abbasi (Computer Scientist)
 * For: Mr. Sarmad Saleem - White Palace Events
 * 
 * This API endpoint checks if a hall is available on a specific date
 * Returns JSON response with availability status
 */

require_once '../includes/config.php';

// Set JSON content type
header('Content-Type: application/json');

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed',
        'available' => false
    ]);
    exit;
}

// Get parameters
$hallId = $_POST['hall_id'] ?? '';
$eventDate = $_POST['event_date'] ?? '';

// Validate parameters
if (empty($hallId) || empty($eventDate)) {
    echo json_encode([
        'success' => false,
        'message' => 'Hall ID and event date are required',
        'available' => false
    ]);
    exit;
}

// Validate date format
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $eventDate)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid date format. Use YYYY-MM-DD',
        'available' => false
    ]);
    exit;
}

// Check if date is in the past
if (strtotime($eventDate) < strtotime(date('Y-m-d'))) {
    echo json_encode([
        'success' => false,
        'message' => 'Cannot book for past dates',
        'available' => false
    ]);
    exit;
}

try {
    // Check if hall exists and is active
    $stmt = $pdo->prepare("SELECT id, name, capacity FROM halls WHERE id = ? AND is_active = 1");
    $stmt->execute([$hallId]);
    $hall = $stmt->fetch();
    
    if (!$hall) {
        echo json_encode([
            'success' => false,
            'message' => 'Hall not found or inactive',
            'available' => false
        ]);
        exit;
    }
    
    // Check for existing bookings on the selected date
    // Exclude cancelled bookings from the check
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as booking_count, 
               GROUP_CONCAT(booking_code) as booking_codes,
               GROUP_CONCAT(booking_status) as statuses
        FROM bookings 
        WHERE hall_id = ? 
        AND event_date = ? 
        AND booking_status != 'cancelled'
    ");
    $stmt->execute([$hallId, $eventDate]);
    $result = $stmt->fetch();
    
    $isAvailable = ($result['booking_count'] == 0);
    
    // Prepare response
    $response = [
        'success' => true,
        'available' => $isAvailable,
        'hall' => [
            'id' => $hall['id'],
            'name' => $hall['name'],
            'capacity' => $hall['capacity']
        ],
        'date' => $eventDate,
        'message' => $isAvailable ? 'Hall is available on this date' : 'Hall is already booked on this date'
    ];
    
    // If not available, include booking details
    if (!$isAvailable) {
        $response['existing_bookings'] = [
            'count' => $result['booking_count'],
            'booking_codes' => explode(',', $result['booking_codes']),
            'statuses' => explode(',', $result['statuses'])
        ];
    }
    
    // Log the availability check
    logActivity('availability_check', "Checked availability for Hall {$hall['name']} on {$eventDate}. Available: " . ($isAvailable ? 'Yes' : 'No'));
    
    echo json_encode($response);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'available' => false,
        'error' => $e->getMessage()
    ]);
    error_log("Availability check error: " . $e->getMessage());
}
?>
