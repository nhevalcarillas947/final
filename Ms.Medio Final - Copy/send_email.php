<?php
// Ensure clean output and proper JSON response
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Clean any previous output
if (ob_get_level()) {
    ob_end_clean();
}

// Start output buffering
ob_start();

// Handle email sending request from the frontend
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Function to ensure only valid JSON is returned
function returnJson($data) {
    // Clean any previous output
    if (ob_get_level()) {
        ob_clean();
    }
    // Ensure correct content type
    if (!headers_sent()) {
        header('Content-Type: application/json');
    }
    echo json_encode($data);
    exit;
}

// Ensure POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    returnJson(['success' => false, 'message' => 'Method not allowed']);
}

// Get the JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    returnJson(['success' => false, 'message' => 'Invalid input data']);
}

// Extract required fields
$toEmail = $input['to_email'] ?? '';
$toName = $input['to_name'] ?? '';
$patientName = $input['patient_name'] ?? '';
$appointmentDate = $input['appointment_date'] ?? '';
$appointmentTime = $input['appointment_time'] ?? '';
$serviceType = $input['service_type'] ?? '';
$additionalNotes = $input['additional_notes'] ?? '';

// Validate required fields
if (empty($toEmail) || empty($toName) || empty($patientName) || empty($appointmentDate) || empty($appointmentTime) || empty($serviceType)) {
    http_response_code(400);
    returnJson(['success' => false, 'message' => 'Missing required fields']);
}

// Check if required files exist before including
if (!file_exists('config/email_config.php')) {
    returnJson(['success' => false, 'message' => 'Configuration file not found: config/email_config.php']);
}

// Include the email configuration
try {
    require_once 'config/email_config.php';
} catch (Exception $e) {
    http_response_code(500);
    returnJson(['success' => false, 'message' => 'Configuration error: ' . $e->getMessage()]);
}

try {
    // Create email configuration instance
    $emailConfig = new EmailConfig();
    
    // Prepare appointment details
    $appointmentDetails = [
        'patient_name' => $patientName,
        'date' => $appointmentDate,
        'time' => $appointmentTime,
        'service' => $serviceType,
        'notes' => $additionalNotes
    ];
    
    // Send the email
    $result = $emailConfig->sendAppointmentEmail($toEmail, $toName, $appointmentDetails);
    
    // Return the result
    returnJson($result);
    
} catch (Exception $e) {
    http_response_code(500);
    returnJson(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}

// End output buffering
if (ob_get_level()) {
    ob_end_clean();
}
?>
?>