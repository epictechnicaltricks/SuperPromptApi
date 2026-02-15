<?php
// spapi.php - Main API Router for Super Prompt Technical Services LLC
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Request-From, Secret-Key');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    // ========================================
    // CONFIGURATION
    // ========================================
    define('ADMIN_EMAIL', 'info@superpromptdubai.com');
    define('CLIENT_EMAIL_FROM', 'noreply@superpromptdubai.com');
    define('COMPANY_NAME', 'Super Prompt Technical Services LLC');
    define('COMPANY_PHONE', '+971 50 559 1779');
    define('COMPANY_TAGLINE', 'Dubai\'s Premier Construction & Technical Services Provider');
    define('COMPANY_ADDRESS', 'Dubai, UAE');
    define('COMPANY_WEBSITE', 'www.superpromptdubai.com');
    define('MANAGING_DIRECTOR', 'B. J. Vaswani');
    define('MD_TITLE', 'Managing Director & Chief Electrical Engineer');
    define('MD_EXPERIENCE', 'Former Chief Engineer - Dubai Metro Project');
    define('COMPANY_GROUP', 'Part of JMP Group');
    define('COMPANY_CERTIFICATION', 'ISO 9001:2015 Certified | RTA Approved');
    define('COMPANY_EXPERIENCE', 'Over 15 Years of Excellence');
    define('PROJECTS_COMPLETED', '500+');

    // ========================================
    // INCLUDE SMTP CONFIGURATION
    // ========================================
    // Include your existing SMTP config
    require __DIR__ . '/classes/smtp_config.php';

    // Check if required files exist
    if (!file_exists('sp_email_templates.php')) {
        throw new Exception('sp_email_templates.php file not found!');
    }

    if (!file_exists('sp_services_data.php')) {
        throw new Exception('sp_services_data.php file not found!');
    }

    // Include helper files
    require_once 'sp_email_templates.php';
    require_once 'sp_services_data.php';

    // ========================================
    // HELPER FUNCTION: Send Email with SMTP
    // ========================================
    function sendEmail($to, $subject, $htmlBody) {
        // Use smtp_mailer() function from your smtp_config.php
        // If smtp_mailer() exists, use it; otherwise fallback to mail()
        if (function_exists('smtp_mailer')) {
            return smtp_mailer($to, $subject, $htmlBody);
        }

        // Fallback to mail() if SMTP not available
        error_log("⚠️ smtp_mailer() not found, using mail() fallback");
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: " . CLIENT_EMAIL_FROM . "\r\n";
        $headers .= "Reply-To: " . ADMIN_EMAIL . "\r\n";

        return mail($to, $subject, $htmlBody, $headers);
    }

    // ========================================
    // REQUEST ROUTING
    // ========================================
    $method = $_SERVER['REQUEST_METHOD'];

    // ========================================
    // API 1: CONTACT US (POST)
    // ========================================
    if ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON: ' . json_last_error_msg());
        }

        if (isset($input['method']) && $input['method'] === 'contactUs') {

            // Validate required fields
            $name = trim($input['name'] ?? '');
            $email = trim($input['email'] ?? '');
            $phone = trim($input['phone'] ?? '');
            $service = trim($input['service'] ?? '');
            $projectDetails = trim($input['projectDetails'] ?? '');

            if (empty($name) || empty($email) || empty($phone) || empty($service)) {
                echo json_encode([
                    "status" => false,
                    "message" => "All fields are required (name, email, phone, service)"
                ]);
                exit;
            }

            // Validate email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo json_encode([
                    "status" => false,
                    "message" => "Invalid email format"
                ]);
                exit;
            }

            // Get current date and time
            $bookingDate = date('l, F j, Y');
            $bookingTime = date('h:i A');
            $timestamp = date('Y-m-d H:i:s');

            // Generate unique reference ID
            $referenceId = 'SP' . date('Ymd') . rand(1000, 9999);

            // Prepare data for email templates
            $data = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'service' => $service,
                'projectDetails' => $projectDetails,
                'bookingDate' => $bookingDate,
                'bookingTime' => $bookingTime,
                'timestamp' => $timestamp,
                'referenceId' => $referenceId
            ];

            // Get email templates
            if (!function_exists('getAdminContactEmail')) {
                throw new Exception('Function getAdminContactEmail not found in sp_email_templates.php');
            }

            if (!function_exists('getClientContactEmail')) {
                throw new Exception('Function getClientContactEmail not found in sp_email_templates.php');
            }

            $adminEmail = getAdminContactEmail($data);
            $clientEmail = getClientContactEmail($data);

            // Send email to Admin via SMTP
            $adminEmailSent = sendEmail(
                ADMIN_EMAIL,
                "New Contact Form - " . $service . " [Ref: " . $referenceId . "]",
                $adminEmail
            );

            // Send acknowledgement email to Client via SMTP
            $clientEmailSent = sendEmail(
                $email,
                "Thank You for Contacting " . COMPANY_NAME . " [Ref: " . $referenceId . "]",
                $clientEmail
            );

            echo json_encode([
                "status" => true,
                "message" => "Your message has been sent successfully! We'll get back to you within 24 hours.",
                "referenceId" => $referenceId,
                "emailStatus" => [
                    "adminEmail" => $adminEmailSent ? "sent" : "failed",
                    "clientEmail" => $clientEmailSent ? "sent" : "failed"
                ],
                "data" => [
                    "name" => $name,
                    "service" => $service,
                    "bookingDate" => $bookingDate,
                    "bookingTime" => $bookingTime
                ]
            ]);
            exit;
        }

        // ========================================
        // API 3: SERVICE REQUEST (POST)
        // ========================================
        if (isset($input['method']) && $input['method'] === 'serviceRequest') {

            // Validate required fields
            $name = trim($input['name'] ?? '');
            $phone = trim($input['phone'] ?? '');
            $serviceType = trim($input['serviceType'] ?? '');
            $location = trim($input['location'] ?? 'Not specified');

            if (empty($name) || empty($phone) || empty($serviceType)) {
                echo json_encode([
                    "status" => false,
                    "message" => "All fields are required (name, phone, serviceType)"
                ]);
                exit;
            }

            // Get current date and time
            $bookingDate = date('l, F j, Y');
            $bookingTime = date('h:i A');
            $timestamp = date('Y-m-d H:i:s');

            // Generate unique reference ID
            $referenceId = 'SR' . date('Ymd') . rand(1000, 9999);

            // Prepare data for email templates
            $data = [
                'name' => $name,
                'phone' => $phone,
                'serviceType' => $serviceType,
                'location' => $location,
                'bookingDate' => $bookingDate,
                'bookingTime' => $bookingTime,
                'timestamp' => $timestamp,
                'referenceId' => $referenceId
            ];

            // Get email templates
            if (!function_exists('getAdminServiceRequestEmail')) {
                throw new Exception('Function getAdminServiceRequestEmail not found in sp_email_templates.php');
            }

            $adminEmail = getAdminServiceRequestEmail($data);

            // Send email to Admin via SMTP
            $emailSent = sendEmail(
                ADMIN_EMAIL,
                "New Service Request - " . $serviceType . " [Ref: " . $referenceId . "]",
                $adminEmail
            );

            echo json_encode([
                "status" => true,
                "message" => "Service request submitted successfully! Our team will contact you soon.",
                "referenceId" => $referenceId,
                "emailStatus" => $emailSent ? "sent" : "failed",
                "data" => [
                    "name" => $name,
                    "phone" => $phone,
                    "serviceType" => $serviceType,
                    "location" => $location,
                    "bookingDate" => $bookingDate,
                    "bookingTime" => $bookingTime
                ]
            ]);
            exit;
        }

        // Invalid method
        echo json_encode([
            "status" => false,
            "message" => "Invalid method. Use 'contactUs' or 'serviceRequest'"
        ]);
        exit;
    }

    // ========================================
    // API 2: GET SERVICE DETAILS (GET)
    // ========================================
    if ($method === 'GET') {

        // Check if getServicesData function exists
        if (!function_exists('getServicesData')) {
            throw new Exception('Function getServicesData not found in sp_services_data.php');
        }

        // Get specific service by ID
        if (isset($_GET['id'])) {
            $serviceId = intval($_GET['id']);
            $services = getServicesData();

            $service = array_filter($services, function($s) use ($serviceId) {
                return $s['id'] === $serviceId;
            });

            if (!empty($service)) {
                echo json_encode([
                    "status" => true,
                    "message" => "Service details retrieved successfully",
                    "data" => array_values($service)[0]
                ]);
            } else {
                echo json_encode([
                    "status" => false,
                    "message" => "Service not found"
                ]);
            }
            exit;
        }

        // Get all services
        echo json_encode([
            "status" => true,
            "message" => "Services retrieved successfully",
            "total" => count(getServicesData()),
            "data" => getServicesData(),
            "company" => [
                "name" => COMPANY_NAME,
                "tagline" => COMPANY_TAGLINE,
                "phone" => COMPANY_PHONE,
                "email" => ADMIN_EMAIL,
                "address" => COMPANY_ADDRESS,
                "website" => COMPANY_WEBSITE,
                "managingDirector" => MANAGING_DIRECTOR,
                "mdTitle" => MD_TITLE,
                "mdExperience" => MD_EXPERIENCE,
                "group" => COMPANY_GROUP,
                "certification" => COMPANY_CERTIFICATION,
                "experience" => COMPANY_EXPERIENCE,
                "projectsCompleted" => PROJECTS_COMPLETED
            ]
        ]);
        exit;
    }

    // ========================================
    // INVALID REQUEST METHOD
    // ========================================
    echo json_encode([
        "status" => false,
        "message" => "Invalid request method. Use GET or POST"
    ]);

} catch (Exception $e) {
    // Catch any errors and return them
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "error" => "Internal Server Error",
        "message" => $e->getMessage(),
        "file" => $e->getFile(),
        "line" => $e->getLine()
    ]);
}
?>
