<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require '../vendor/autoload.php';

// Database connection for payment processing
require_once '../config/databaseConnector.php';

// Payment Configuration Class
class PaymentGateway {
    private $mail;
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
        $this->initializeMailer();
    }
    
    private function initializeMailer() {
        //Create an instance; passing `true` enables exceptions
        $this->mail = new PHPMailer(true);
        
        try {
            //Server settings for Gmail SMTP
            $this->mail->SMTPDebug = SMTP::DEBUG_OFF;                    // Disable debug output for production
            $this->mail->isSMTP();                                       // Send using SMTP
            $this->mail->Host       = 'smtp.gmail.com';                   // Gmail SMTP server
            $this->mail->SMTPAuth   = true;                               // Enable SMTP authentication
            $this->mail->Username   = 'skylabbistr0@gmail.com';          // Gmail username
            $this->mail->Password   = 'leloghvepgxqbzxh';                // Gmail app password
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;    // Enable TLS encryption
            $this->mail->Port       = 587;                               // TCP port for TLS
            
            // Set default sender
            $this->mail->setFrom('skylabbistr0@gmail.com', 'SKYLAB BISTRO');
            
        } catch (Exception $e) {
            error_log("Mailer initialization failed: " . $e->getMessage());
        }
    }
    
    /**
     * Send payment confirmation email
     */
    public function sendPaymentConfirmation($customerEmail, $customerName, $orderDetails) {
        try {
            // Recipients
            $this->mail->addAddress($customerEmail, $customerName);
            $this->mail->addReplyTo('skylabbistr0@gmail.com', 'SKYLAB BISTRO Support');
            
            // Content
            $this->mail->isHTML(true);
            $this->mail->Subject = 'Payment Confirmation - SKYLAB BISTRO';
            
            // Generate HTML email body
            $htmlBody = $this->generatePaymentEmailHTML($customerName, $orderDetails);
            $this->mail->Body = $htmlBody;
            $this->mail->AltBody = $this->generatePaymentEmailText($customerName, $orderDetails);
            
            $this->mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Payment confirmation email failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send invoice email
     */
    public function sendInvoice($customerEmail, $customerName, $invoiceData) {
        try {
            // Recipients
            $this->mail->addAddress($customerEmail, $customerName);
            $this->mail->addReplyTo('skylabbistr0@gmail.com', 'SKYLAB BISTRO Billing');
            
            // Content
            $this->mail->isHTML(true);
            $this->mail->Subject = 'Invoice - SKYLAB BISTRO';
            
            // Generate HTML invoice body
            $htmlBody = $this->generateInvoiceEmailHTML($customerName, $invoiceData);
            $this->mail->Body = $htmlBody;
            $this->mail->AltBody = $this->generateInvoiceEmailText($customerName, $invoiceData);
            
            $this->mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Invoice email failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send payment reminder
     */
    public function sendPaymentReminder($customerEmail, $customerName, $paymentDetails) {
        try {
            // Recipients
            $this->mail->addAddress($customerEmail, $customerName);
            $this->mail->addReplyTo('skylabbistr0@gmail.com', 'SKYLAB BISTRO Billing');
            
            // Content
            $this->mail->isHTML(true);
            $this->mail->Subject = 'Payment Reminder - SKYLAB BISTRO';
            
            // Generate HTML reminder body
            $htmlBody = $this->generateReminderEmailHTML($customerName, $paymentDetails);
            $this->mail->Body = $htmlBody;
            $this->mail->AltBody = $this->generateReminderEmailText($customerName, $paymentDetails);
            
            $this->mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Payment reminder email failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Process payment and send confirmation
     */
    public function processPayment($paymentData) {
        try {
            // Here you would integrate with your actual payment gateway
            // For now, we'll simulate a successful payment
            
            $paymentId = $this->generatePaymentId();
            $paymentStatus = 'completed';
            
            // Save payment to database
            $this->savePaymentToDatabase($paymentData, $paymentId, $paymentStatus);
            
            // Send confirmation email
            $this->sendPaymentConfirmation(
                $paymentData['customer_email'],
                $paymentData['customer_name'],
                $paymentData['order_details']
            );
            
            return [
                'success' => true,
                'payment_id' => $paymentId,
                'status' => $paymentStatus,
                'message' => 'Payment processed successfully'
            ];
            
        } catch (Exception $e) {
            error_log("Payment processing failed: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Payment processing failed: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Generate unique payment ID
     */
    private function generatePaymentId() {
        return 'PAY-' . date('Ymd') . '-' . uniqid();
    }
    
    /**
     * Save payment information to database
     */
    private function savePaymentToDatabase($paymentData, $paymentId, $status) {
        try {
            $stmt = $this->conn->prepare("
                INSERT INTO payments (payment_id, customer_id, amount, currency, status, payment_method, created_at)
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            
            $stmt->execute([
                $paymentId,
                $paymentData['customer_id'] ?? null,
                $paymentData['amount'],
                $paymentData['currency'] ?? 'PHP',
                $status,
                $paymentData['payment_method'] ?? 'online'
            ]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Failed to save payment to database: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate HTML email body for payment confirmation
     */
    private function generatePaymentEmailHTML($customerName, $orderDetails) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>Payment Confirmation</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #03733f; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .button { display: inline-block; padding: 10px 20px; background-color: #03733f; color: white; text-decoration: none; border-radius: 5px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>SKYLAB BISTRO</h1>
                    <h2>Payment Confirmation</h2>
                </div>
                <div class='content'>
                    <p>Dear {$customerName},</p>
                    <p>Thank you for your payment! Your transaction has been processed successfully.</p>
                    <p><strong>Order Details:</strong></p>
                    <p>{$orderDetails}</p>
                    <p>If you have any questions, please don't hesitate to contact us.</p>
                    <p>Best regards,<br>SKYLAB BISTRO Team</p>
                </div>
                <div class='footer'>
                    <p>This is an automated message. Please do not reply to this email.</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Generate text email body for payment confirmation
     */
    private function generatePaymentEmailText($customerName, $orderDetails) {
        return "Dear {$customerName},\n\n" .
               "Thank you for your payment! Your transaction has been processed successfully.\n\n" .
               "Order Details: {$orderDetails}\n\n" .
               "If you have any questions, please don't hesitate to contact us.\n\n" .
               "Best regards,\nSKYLAB BISTRO Team";
    }
    
    /**
     * Generate HTML email body for invoice
     */
    private function generateInvoiceEmailHTML($customerName, $invoiceData) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>Invoice</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #03733f; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .invoice-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                .invoice-table th, .invoice-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                .invoice-table th { background-color: #f2f2f2; }
                .total { font-weight: bold; font-size: 18px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>SKYLAB BISTRO</h1>
                    <h2>Invoice</h2>
                </div>
                <div class='content'>
                    <p>Dear {$customerName},</p>
                    <p>Please find your invoice attached below:</p>
                    <p>Invoice Number: {$invoiceData['invoice_number']}</p>
                    <p>Date: {$invoiceData['date']}</p>
                    <p>Due Date: {$invoiceData['due_date']}</p>
                    <p>Total Amount: ₱{$invoiceData['total_amount']}</p>
                    <p>Best regards,<br>SKYLAB BISTRO Team</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Generate text email body for invoice
     */
    private function generateInvoiceEmailText($customerName, $invoiceData) {
        return "Dear {$customerName},\n\n" .
               "Please find your invoice details below:\n\n" .
               "Invoice Number: {$invoiceData['invoice_number']}\n" .
               "Date: {$invoiceData['date']}\n" .
               "Due Date: {$invoiceData['due_date']}\n" .
               "Total Amount: ₱{$invoiceData['total_amount']}\n\n" .
               "Best regards,\nSKYLAB BISTRO Team";
    }
    
    /**
     * Generate HTML email body for payment reminder
     */
    private function generateReminderEmailHTML($customerName, $paymentDetails) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>Payment Reminder</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #f28f16; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .button { display: inline-block; padding: 10px 20px; background-color: #03733f; color: white; text-decoration: none; border-radius: 5px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>SKYLAB BISTRO</h1>
                    <h2>Payment Reminder</h2>
                </div>
                <div class='content'>
                    <p>Dear {$customerName},</p>
                    <p>This is a friendly reminder that payment is due for your recent order.</p>
                    <p><strong>Amount Due:</strong> ₱{$paymentDetails['amount']}</p>
                    <p><strong>Due Date:</strong> {$paymentDetails['due_date']}</p>
                    <p>Please process your payment at your earliest convenience.</p>
                    <p>Best regards,<br>SKYLAB BISTRO Team</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Generate text email body for payment reminder
     */
    private function generateReminderEmailText($customerName, $paymentDetails) {
        return "Dear {$customerName},\n\n" .
               "This is a friendly reminder that payment is due for your recent order.\n\n" .
               "Amount Due: ₱{$paymentDetails['amount']}\n" .
               "Due Date: {$paymentDetails['due_date']}\n\n" .
               "Please process your payment at your earliest convenience.\n\n" .
               "Best regards,\nSKYLAB BISTRO Team";
    }
}

// Test the payment system (remove this in production)
if (isset($_GET['test']) && $_GET['test'] === 'true') {
    try {
        $paymentGateway = new PaymentGateway($conn);
        
        // Test payment confirmation
        $testResult = $paymentGateway->sendPaymentConfirmation(
            'test@example.com',
            'Test Customer',
            'Test order details'
        );
        
        if ($testResult) {
            echo "✅ SMTP configuration successful! Test email sent.";
        } else {
            echo "❌ SMTP configuration failed. Check error logs.";
        }
        
    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage();
    }
}

// Example usage for future implementation:
/*
$paymentGateway = new PaymentGateway($conn);

// Process a payment
$paymentData = [
    'customer_id' => 123,
    'customer_name' => 'John Doe',
    'customer_email' => 'john@example.com',
    'amount' => 1500.00,
    'currency' => 'PHP',
    'payment_method' => 'credit_card',
    'order_details' => 'Order #12345 - 2x Pasta, 1x Salad'
];

$result = $paymentGateway->processPayment($paymentData);

if ($result['success']) {
    echo "Payment processed: " . $result['payment_id'];
} else {
    echo "Payment failed: " . $result['message'];
}
*/
?>