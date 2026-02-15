<?php
// sp_email_templates.php - Email Templates for Super Prompt Technical Services LLC

// ========================================
// ADMIN EMAIL: Contact Form Submission
// ========================================
function getAdminContactEmail($data) {
    $companyName = defined('COMPANY_NAME') ? COMPANY_NAME : 'Super Prompt Technical Services LLC';
    $companyPhone = defined('COMPANY_PHONE') ? COMPANY_PHONE : '+971 50 559 1779';
    
    
    
    // Format phone number for WhatsApp (remove any spaces, dashes, or special characters)
    $whatsappPhone = preg_replace('/[^0-9+]/', '', $data['phone']);
    $whatsappMessage = urlencode("Hi " . $data['name'] . ", this is regarding your service request (Ref: " . $data['referenceId'] . "). How can we help you?");
    $whatsappLink = "https://wa.me/" . $whatsappPhone . "?text=" . $whatsappMessage;
    

    $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            line-height: 1.6;
            color: #1d1d1f;
            margin: 0;
            padding: 0;
            background-color: #f5f5f7;
        }
        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .header {
            background: linear-gradient(135deg, #1d1d1f 0%, #424245 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .company-name {
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #f5c842;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .badge {
            display: inline-block;
            background: #f5c842;
            color: #1d1d1f;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin-top: 15px;
        }
        .content {
            padding: 40px 30px;
        }
        .alert-box {
            background: #fff9e6;
            border-left: 4px solid #f5c842;
            padding: 18px;
            margin-bottom: 30px;
            border-radius: 8px;
        }
        .section-title {
            color: #1d1d1f;
            font-size: 18px;
            font-weight: 600;
            margin: 30px 0 20px;
        }
        .info-card {
            background: #f5f5f7;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .info-item {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #e5e5e7;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            flex: 0 0 140px;
            font-weight: 500;
            color: #6e6e73;
            font-size: 14px;
        }
        .info-value {
            flex: 1;
            color: #1d1d1f;
            font-weight: 500;
            font-size: 14px;
        }
        .info-value a {
            color: #0071e3;
            text-decoration: none;
        }
        .project-box {
            background: #f5f5f7;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
        }
        .project-box h3 {
            margin: 0 0 12px;
            color: #1d1d1f;
            font-size: 16px;
            font-weight: 600;
        }
         .action-buttons {
            text-align: center;
            margin: 35px 0;
        }
        .action-button {
            display: inline-block;
            background: #0071e3;
            color: white;
            padding: 14px 32px;
            text-decoration: none;
            border-radius: 24px;
            margin: 5px;
            font-weight: 600;
            font-size: 14px;
        }
        .action-button.secondary {
            background: #1d1d1f;
        }
        .action-button.whatsapp {
            background: #25D366;
        }
        .action-button.whatsapp:hover {
            background: #1fb855;
        }
        .project-box p {
            margin: 0;
            line-height: 1.6;
            color: #6e6e73;
            font-size: 14px;
        }
        .action-button {
            display: inline-block;
            background: #0071e3;
            color: white;
            padding: 14px 32px;
            text-decoration: none;
            border-radius: 24px;
            margin-top: 20px;
            font-weight: 600;
            font-size: 14px;
        }
        .footer {
            background: #f5f5f7;
            padding: 30px;
            text-align: center;
            font-size: 12px;
            color: #6e6e73;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="company-name">SUPER PROMPT TECHNICAL SERVICES LLC</div>
            <h1>New Contact Request</h1>
            <span class="badge">REF: ' . htmlspecialchars($data['referenceId']) . '</span>
        </div>

        <div class="content">
            <div class="alert-box">
                <strong>⚡ Action Required</strong><br>
                A new customer inquiry needs your attention. Please respond within 24 hours.
            </div>

            <h2 class="section-title">Customer Information</h2>

            <div class="info-card">
                <div class="info-item">
                    <div class="info-label">Name: </div>
                    <div class="info-value"><strong>' . htmlspecialchars($data['name']) . '</strong></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email: </div>
                    <div class="info-value"><a href="mailto:' . htmlspecialchars($data['email']) . '">' . htmlspecialchars($data['email']) . '</a></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Phone: </div>
                    <div class="info-value"><a href="tel:' . htmlspecialchars($data['phone']) . '">' . htmlspecialchars($data['phone']) . '</a></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Service: </div>
                    <div class="info-value"><strong>' . htmlspecialchars($data['service']) . '</strong></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Date: </div>
                    <div class="info-value">' . htmlspecialchars($data['bookingDate']) . '</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Time: </div>
                    <div class="info-value">' . htmlspecialchars($data['bookingTime']) . '</div>
                </div>
            </div>


            
                <h3>📝 Project Details</h3>
                <p>' . nl2br(htmlspecialchars($data['projectDetails'])) . '</p>
            </div>
<div class="project-box">
            <center>
            <div class="action-buttons">
                <a href="tel:' . htmlspecialchars($data['phone']) . '" class="action-button">📞 Call Customer</a>
                
                 <a href="' . $whatsappLink . '" class="action-button whatsapp" target="_blank">
                    💬 Chat on WhatsApp
                </a>
                </div>
            </center>
            
        </div>

        <div class="footer">
            <p><strong>Reference ID:</strong> ' . htmlspecialchars($data['referenceId']) . '</p>
            <p><strong>Timestamp:</strong> ' . htmlspecialchars($data['timestamp']) . '</p>
            <p>Auto-generated from website contact form</p>
        </div>
    </div>
</body>
</html>';

    return $html;
}

// ========================================
// CLIENT EMAIL: Contact Form Acknowledgement
// ========================================
function getClientContactEmail($data) {
    $companyName = defined('COMPANY_NAME') ? COMPANY_NAME : 'Super Prompt Technical Services LLC';
    $companyPhone = defined('COMPANY_PHONE') ? COMPANY_PHONE : '+971 50 559 1779';
    $adminEmail = defined('ADMIN_EMAIL') ? ADMIN_EMAIL : 'info@superpromptdubai.com';

    $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            line-height: 1.6;
            color: #1d1d1f;
            margin: 0;
            padding: 0;
            background-color: #f5f5f7;
        }
        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .header {
            background: linear-gradient(135deg, #1d1d1f 0%, #424245 100%);
            color: white;
            padding: 50px 30px;
            text-align: center;
        }
        .success-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        .company-name {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1.2px;
            color: #f5c842;
            margin-bottom: 12px;
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
        }
        .header p {
            margin: 12px 0 0;
            font-size: 15px;
            opacity: 0.9;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 17px;
            color: #1d1d1f;
            margin-bottom: 25px;
            font-weight: 500;
        }
        .message-box {
            background: linear-gradient(135deg, #e3f2fd 0%, #f0f9ff 100%);
            border-left: 4px solid #0071e3;
            padding: 24px;
            margin: 25px 0;
            border-radius: 12px;
        }
        .message-box p {
            margin: 0;
            color: #1d1d1f;
            line-height: 1.7;
            font-size: 15px;
        }
        .highlight {
            color: #f5c842;
            font-weight: 600;
        }
        .details-card {
            background: #f5f5f7;
            border-radius: 12px;
            padding: 24px;
            margin: 30px 0;
        }
        .details-card h3 {
            margin: 0 0 20px;
            color: #1d1d1f;
            font-size: 18px;
            font-weight: 600;
            padding-bottom: 12px;
            border-bottom: 2px solid #f5c842;
        }
        .detail-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #e5e5e7;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            flex: 0 0 150px;
            font-weight: 500;
            color: #6e6e73;
            font-size: 14px;
        }
        .detail-value {
            flex: 1;
            color: #1d1d1f;
            font-weight: 500;
            font-size: 14px;
        }
        .contact-box {
            background: #fff9e6;
            border: 2px solid #f5c842;
            border-radius: 12px;
            padding: 28px;
            margin: 30px 0;
            text-align: center;
        }
        .contact-box h3 {
            margin: 0 0 18px;
            color: #1d1d1f;
            font-size: 18px;
            font-weight: 600;
        }
        .contact-box p {
            margin: 10px 0;
            font-size: 15px;
            color: #424245;
        }
        .contact-box a {
            color: #0071e3;
            text-decoration: none;
            font-weight: 600;
        }
        .footer {
            background: #1d1d1f;
            color: white;
            padding: 35px 30px;
            text-align: center;
        }
        .footer-company {
            font-size: 20px;
            font-weight: 700;
            color: #f5c842;
            margin-bottom: 8px;
        }
        .footer p {
            margin: 6px 0;
            font-size: 13px;
            opacity: 0.8;
        }
        .footer a {
            color: #f5c842;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="success-icon">✅</div>
            <div class="company-name">SUPER PROMPT TECHNICAL SERVICES LLC</div>
            <h1>Thank You!</h1>
            <p>Your request has been received</p>
        </div>

        <div class="content">
            <p class="greeting">Dear <strong>' . htmlspecialchars($data['name']) . '</strong>,</p>

            <div class="message-box">
                <p>
                    Thank you for contacting <strong>Super Prompt Technical Services LLC</strong>. 
                    We have received your inquiry regarding <strong class="highlight">' . htmlspecialchars($data['service']) . '</strong>.
                </p>
            </div>

            <p style="font-size: 15px; line-height: 1.7; color: #424245;">
                Our team of experienced professionals will review your requirements and respond within <strong>24 hours</strong>. 
                With over 15 years of excellence in construction and technical services, we are committed to delivering world-class solutions.
            </p>

            <div class="details-card">
                <h3>📋 Your Submission Details</h3>
                <div class="detail-row">
                    <div class="detail-label">Reference ID</div>
                    <div class="detail-value"><strong>' . htmlspecialchars($data['referenceId']) . '</strong></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Service Requested</div>
                    <div class="detail-value highlight">' . htmlspecialchars($data['service']) . '</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Submission Date</div>
                    <div class="detail-value">' . htmlspecialchars($data['bookingDate']) . '</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Submission Time</div>
                    <div class="detail-value">' . htmlspecialchars($data['bookingTime']) . '</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Your Email</div>
                    <div class="detail-value">' . htmlspecialchars($data['email']) . '</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Your Phone</div>
                    <div class="detail-value">' . htmlspecialchars($data['phone']) . '</div>
                </div>
            </div>

            <div class="contact-box">
                <h3>📞 Need Immediate Assistance?</h3>
                <p>For urgent requirements, contact us directly:</p>
                <p>Phone: <a href="tel:' . $companyPhone . '">' . $companyPhone . '</a></p>
                <p>Email: <a href="mailto:' . $adminEmail . '">' . $adminEmail . '</a></p>
            </div>

            <p style="font-size: 14px; color: #6e6e73; text-align: center; margin-top: 30px;">
                We look forward to serving you!
            </p>
        </div>

        <div class="footer">
            <div class="footer-company">Super Prompt Technical Services LLC</div>
            <p>Dubai Premier Construction and Technical Services Provider</p>
            <p>Part of JMP Group | ISO 9001:2015 Certified | RTA Approved</p>
            <p>Over 15 Years of Excellence | 500+ Projects Completed</p>
            <p style="margin-top: 15px;">Mobile: <a href="tel:' . $companyPhone . '">' . $companyPhone . '</a></p>
            <p>Email: <a href="mailto:' . $adminEmail . '">' . $adminEmail . '</a></p>
            <p>Dubai, UAE</p>
            <p style="margin-top: 15px; font-size: 11px; opacity: 0.6;">Copyright ' . date('Y') . ' Super Prompt Technical Services LLC. All rights reserved.</p>
        </div>
    </div>
</body>
</html>';

    return $html;
}

// ========================================
// ADMIN EMAIL: Service Request Submission
// ========================================
function getAdminServiceRequestEmail($data) {
    $companyName = defined('COMPANY_NAME') ? COMPANY_NAME : 'Super Prompt Technical Services LLC';
    
    // Format phone number for WhatsApp (remove any spaces, dashes, or special characters)
    $whatsappPhone = preg_replace('/[^0-9+]/', '', $data['phone']);
    $whatsappMessage = urlencode("Hi " . $data['name'] . ", this is regarding your service request (Ref: " . $data['referenceId'] . "). How can we help you?");
    $whatsappLink = "https://wa.me/" . $whatsappPhone . "?text=" . $whatsappMessage;

    $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            line-height: 1.6;
            color: #1d1d1f;
            margin: 0;
            padding: 0;
            background-color: #f5f5f7;
        }
        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .header {
            background: linear-gradient(135deg, #f5c842 0%, #f4d665 100%);
            color: #1d1d1f;
            padding: 40px 30px;
            text-align: center;
        }
        .bell-icon {
            font-size: 56px;
            margin-bottom: 15px;
        }
        .company-name {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.2px;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .badge {
            display: inline-block;
            background: #1d1d1f;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin-top: 15px;
        }
        .content {
            padding: 40px 30px;
        }
        .urgent-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 12px;
            text-align: center;
        }
        .urgent-box strong {
            color: #1d1d1f;
            font-size: 16px;
            font-weight: 700;
        }
        .service-highlight {
            background: linear-gradient(135deg, #e3f2fd 0%, #f0f9ff 100%);
            border-left: 4px solid #0071e3;
            padding: 20px;
            margin: 25px 0;
            border-radius: 12px;
        }
        .service-highlight h3 {
            margin: 0 0 12px;
            color: #0071e3;
            font-size: 15px;
            font-weight: 600;
        }
        .service-highlight p {
            font-size: 22px;
            font-weight: 700;
            color: #1d1d1f;
            margin: 0;
        }
        .section-title {
            color: #1d1d1f;
            font-size: 18px;
            font-weight: 600;
            margin: 30px 0 20px;
        }
        .info-card {
            background: #f5f5f7;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .info-item {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #e5e5e7;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            flex: 0 0 140px;
            font-weight: 500;
            color: #6e6e73;
            font-size: 14px;
        }
        .info-value {
            flex: 1;
            color: #1d1d1f;
            font-weight: 500;
            font-size: 14px;
        }
        .info-value a {
            color: #0071e3;
            text-decoration: none;
            font-weight: 600;
        }
        .action-buttons {
            text-align: center;
            margin: 35px 0;
        }
        .action-button {
            display: inline-block;
            background: #0071e3;
            color: white;
            padding: 14px 32px;
            text-decoration: none;
            border-radius: 24px;
            margin: 5px;
            font-weight: 600;
            font-size: 14px;
        }
        .action-button.secondary {
            background: #1d1d1f;
        }
        .action-button.whatsapp {
            background: #25D366;
        }
        .action-button.whatsapp:hover {
            background: #1fb855;
        }
        .footer {
            background: #f5f5f7;
            padding: 30px;
            text-align: center;
            font-size: 12px;
            color: #6e6e73;
        }
        .footer p {
            margin: 6px 0;
        }
        .footer strong {
            color: #1d1d1f;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="bell-icon">🔔</div>
            <div class="company-name">SUPER PROMPT TECHNICAL SERVICES LLC</div>
            <h1>New Service Request</h1>
            <span class="badge">REF: ' . htmlspecialchars($data['referenceId']) . '</span>
        </div>

        <div class="content">
            <div class="urgent-box">
                <strong>⚡ URGENT: Customer Waiting for Response</strong>
            </div>

            <div class="service-highlight">
                <h3>🔧 Requested Service</h3>
                <p>' . htmlspecialchars($data['serviceType']) . '</p>
            </div>

            <h2 class="section-title">Customer Details</h2>

            <div class="info-card">
                <div class="info-item">
                    <div class="info-label">Name: </div>
                    <div class="info-value"><strong>' . htmlspecialchars($data['name']) . '</strong></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Phone: </div>
                    <div class="info-value">
                        <a href="tel:' . htmlspecialchars($data['phone']) . '">' . htmlspecialchars($data['phone']) . '</a>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Location: </div>
                    <div class="info-value">' . htmlspecialchars($data['location']) . '</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Service: </div>
                    <div class="info-value"><strong>' . htmlspecialchars($data['serviceType']) . '</strong></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Date: </div>
                    <div class="info-value">' . htmlspecialchars($data['bookingDate']) . '</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Time:</div>
                    <div class="info-value">' . htmlspecialchars($data['bookingTime']) . '</div>
                </div>
            </div>

            <div class="action-buttons">
                <a href="tel:' . htmlspecialchars($data['phone']) . '" class="action-button">
                    📞 Call Customer
                </a>
                <a href="' . $whatsappLink . '" class="action-button whatsapp" target="_blank">
                    💬 Chat on WhatsApp
                </a>
             
            </div>
        </div>

        <div class="footer">
            <p><strong>Reference ID:</strong> ' . htmlspecialchars($data['referenceId']) . '</p>
            <p><strong>Timestamp:</strong> ' . htmlspecialchars($data['timestamp']) . '</p>
            <p>Auto-generated from service request system</p>
            <p style="color: #dc3545; font-weight: 600; margin-top: 12px;">Please respond within 2 hours for customer satisfaction</p>
        </div>
    </div>
</body>
</html>';

    return $html;
}

?>
