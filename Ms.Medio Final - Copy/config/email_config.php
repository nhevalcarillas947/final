<?php
// Email configuration for PHPMailer
// Try to load via Composer first, otherwise load from PHPMailer-master directory
if (file_exists(dirname(__DIR__) . '/vendor/autoload.php')) {
    require_once dirname(__DIR__) . '/vendor/autoload.php';
} else {
    // Load PHPMailer from PHPMailer-master/src directory
    if (file_exists(dirname(__DIR__) . '/PHPMailer-master/src/PHPMailer.php')) {
        require_once dirname(__DIR__) . '/PHPMailer-master/src/PHPMailer.php';
        require_once dirname(__DIR__) . '/PHPMailer-master/src/SMTP.php';
        require_once dirname(__DIR__) . '/PHPMailer-master/src/Exception.php';
    } else {
        // Throw an error if PHPMailer is not found
        throw new Exception('PHPMailer library not found. Please install via Composer or ensure PHPMailer-master directory is present.');
    }
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


class EmailConfig {
    private $mail;
    
    public function __construct() {
        $this->mail = new PHPMailer(true);
        
        // Server settings
        $this->mail->isSMTP();                                            // Send using SMTP
        $this->mail->Host       = 'smtp.gmail.com';                     // Set the SMTP server to send through
        $this->mail->SMTPAuth   = true;                                   // Enable SMTP authentication
        $this->mail->Username   = 'nhevalcarillas947@gmail.com';                 // SMTP username - REPLACE WITH YOUR EMAIL
        $this->mail->Password   = 'rvfwgnisivqpskug';                    // SMTP password - REPLACE WITH YOUR APP PASSWORD
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption
        $this->mail->Port       = 587;                                    // TCP port to connect to
        
        // Recipients
        $this->mail->setFrom('nhevalcarillas947@gmail.com', 'Paknaan Health Center Admin');
        
        // Content
        $this->mail->isHTML(true);                                         // Set email format to HTML
        $this->mail->CharSet = 'UTF-8';
        $this->mail->SMTPDebug = 0; // Disable SMTP debug output to prevent HTML in JSON responses
    }
    
    public function sendAppointmentEmail($toEmail, $toName, $appointmentDetails) {
        try {
            // Recipients
            $this->mail->addAddress($toEmail, $toName);
            
            // Content
            $this->mail->Subject = 'Appointment Confirmation - Paknaan Health Center';
            
            $message = $this->buildAppointmentEmail($appointmentDetails);
            $this->mail->Body    = $message;
            $this->mail->AltBody = $this->buildPlainTextEmail($appointmentDetails);
            
            $this->mail->send();
            return ['success' => true, 'message' => 'Email sent successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => "Email could not be sent. Mailer Error: {$this->mail->ErrorInfo}"];
        }
    }
    
    private function buildAppointmentEmail($details) {
        $formattedDate = date('l, F j, Y', strtotime($details['date']));
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Appointment Confirmation</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #1a73e8; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .details { margin: 20px 0; padding: 15px; background-color: white; border-radius: 5px; }
                .footer { padding: 20px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Paknaan Health Center</h2>
                    <p>Appointment Confirmation</p>
                </div>
                
                <div class='content'>
                    <p>Dear {$details['patient_name']},</p>
                    
                    <p>Your appointment has been confirmed with the following details:</p>
                    
                    <div class='details'>
                        <h3>Appointment Details:</h3>
                        <p><strong>Date:</strong> {$formattedDate}</p>
                        <p><strong>Time:</strong> {$details['time']}</p>
                        <p><strong>Service:</strong> {$details['service']}</p>
                        " . (!empty($details['notes']) ? "<p><strong>Notes:</strong> {$details['notes']}</p>" : "") . "
                    </div>
                    
                    <p>Please arrive 15 minutes before your scheduled time. Bring your barangay ID and any previous medical records if applicable.</p>
                    
                    <p>If you need to reschedule or have any questions, please contact us.</p>
                    
                    <p>Thank you,</p>
                    <p><strong>Barangay Paknaan Health Center</strong></p>
                </div>
                
                <div class='footer'>
                    <p>This is an automated message, please do not reply to this email.</p>
                    <p>&copy; 2023 Barangay Paknaan Health Center. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    private function buildPlainTextEmail($details) {
        $formattedDate = date('l, F j, Y', strtotime($details['date']));
        
        $message = "Appointment Confirmation - Paknaan Health Center\n\n";
        $message .= "Dear {$details['patient_name']},\n\n";
        $message .= "Your appointment has been confirmed with the following details:\n\n";
        $message .= "Date: {$formattedDate}\n";
        $message .= "Time: {$details['time']}\n";
        $message .= "Service: {$details['service']}\n";
        
        if (!empty($details['notes'])) {
            $message .= "Notes: {$details['notes']}\n";
        }
        
        $message .= "\nPlease arrive 15 minutes before your scheduled time. Bring your barangay ID and any previous medical records if applicable.\n\n";
        $message .= "Thank you,\n";
        $message .= "Barangay Paknaan Health Center\n";
        
        return $message;
    }
}
?>