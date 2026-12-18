<?php
// Local testing complete on the 15/12/2026

// Enable output buffering
ob_start();

// Production error handling
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// HTTP request method validation
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method Not Allowed');
}

// Country blocking validation
require_once __DIR__ . '/country-blocker.php';

$visitor_ip = $_SERVER['REMOTE_ADDR'] ?? '';

if (isCountryBlocked($visitor_ip)) {
    http_response_code(403);
    exit('Forbidden');
}

// Honeypot validation
if (
    !isset($_POST['enquiry_code']) ||
    !is_string($_POST['enquiry_code']) ||
    trim($_POST['enquiry_code']) !== ''
) {
    http_response_code(400);
    exit;
}

// Form source validation
$form_source = $_POST['form_source'] ?? '';

if (!in_array($form_source, ['contact', 'cv-download'], true)) {
    http_response_code(400);
    exit('Invalid Form Source');
}

// Enquiry reason validation
$reason = $_POST['reason'] ?? '';

$allowed_reasons = [
    'contact' => [
        'downloadCV',
        'consultancy',
        'agile',
        'contract',
        'general'
    ],
    'cv-download' => [
        'downloadCV'
    ]
];

if (!in_array($reason, $allowed_reasons[$form_source], true)) {
    http_response_code(400);
    exit('Invalid Enquiry Reason');
}

// Form-specific field validation
$common_fields = [
    'form_source',
    'security_token',
    'enquiry_code',
    'first-name',
    'last-name',
    'company',
    'email',
    'reason'
];

$form_fields = [
    'contact' => [
        'telephone',
        'free-text'
    ],
    'cv-download' => [
        'specific-role',
        'role-details'
    ]
];

$allowed_fields = array_merge(
    $common_fields,
    $form_fields[$form_source]
);

// Reject unexpected fields and invalid data types
foreach ($_POST as $field => $value) {
    if (!in_array($field, $allowed_fields, true) ||
        !is_string($value)) {
        http_response_code(400);
        exit('Invalid Form Data');
    }
}

// Validate common required fields
$required_fields = [
    'first-name',
    'last-name',
    'email'
];

foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) ||
        trim($_POST[$field]) === '') {
        http_response_code(400);
        exit('Missing Required Form Data');
    }
}

// Conditional role information validation
$specific_role = '';
$role_details = '';

if ($form_source === 'cv-download') {
    $specific_role = $_POST['specific-role'] ?? '';
    $role_details = trim($_POST['role-details'] ?? '');

    // Validate Yes/No selection
    if (!in_array($specific_role, ['yes', 'no'], true)) {
        http_response_code(400);
        exit('Invalid Specific Role Selection');
    }

    // Validate conditional role details
    if ($specific_role === 'yes') {
        if ($role_details === '') {
            http_response_code(400);
            exit('Missing Role Details');
        }

        if (mb_strlen($role_details, 'UTF-8') > 250) {
            http_response_code(400);
            exit('Role Details Exceed Maximum Length');
        }
    } else {
        $role_details = '';
    }
}

// Form security and timing validation
$security_error = true;
$minimum_completion_time = 12;
$maximum_token_age = 3600;

$security_token = $_POST['security_token'] ?? '';

if (
    is_string($security_token) &&
    preg_match('/\A[a-f0-9]{64}\z/', $security_token)
) {
    if (session_start()) {

        $token_data =
            $_SESSION['form_security'][$security_token] ?? null;

        if (
            is_array($token_data) &&
            isset($token_data['created'], $token_data['form_source']) &&
            $token_data['form_source'] === $form_source
        ) {
            $elapsed_time = time() - $token_data['created'];

            if (
                $elapsed_time >= $minimum_completion_time &&
                $elapsed_time <= $maximum_token_age
            ) {
                $security_error = false;

                // Prevent reuse of an accepted security token
                unset($_SESSION['form_security'][$security_token]);
            }
        }

        session_write_close();
    }
}

if ($security_error) {
    http_response_code(422);
}
?>
<!doctype html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Mike Speight | Senior IT Consultant & Agile Delivery Professional</title>
    <meta name="description"
        content="Contact Mike Speight regarding IT consultancy, Agile delivery, Scrum, UX/UI architecture, SEO, digital strategy and contract or consultancy opportunities.">

    <link type="image/x-icon" href="assets/images/favicon.ico?" rel="icon">

    <!-- Google webmaster tools meta tag DO NOT REMOVE -->
    <meta name="google-site-verification" content="DFziy1QnQYQdvfn4rC4yOmOuS1_naBC15bHg29oLLJ8"/>

    <link href="css/styles.css" rel="stylesheet"/>
    <link href="css/animate.css" rel="stylesheet"/>
    <link href="css/flexslider.css" rel="stylesheet"/>
    <link href="css/jquery.sidr.light.css" rel="stylesheet"/>

    <script type="text/javascript" src="scripts/jquery-1.10.2.js"></script>
    <script type="text/javascript" src="scripts/jquery-ui-1.10.2/jquery-ui-1.10.2.custom.js"></script>
    <script type="text/javascript" src="scripts/jquery.sidr.js"></script>
    <script type="text/javascript" src="scripts/jquery.flexslider.js"></script>
    <script type="text/javascript" src="scripts/underscore-min.js"></script>
    <script type="text/javascript" src="scripts/modernizr-latest-development.js"></script>
    <script type="text/javascript" src="scripts/online-portfolio.js"></script>

</head>
<body class="update">

<div id="page-wrapper">
    <div id="top-menu-bar">
        <nav>
            <a href="/" class="logo"><span class="first">mike-</span><span class="second">speight</span><span
                    class="third">.co.uk</span></a>
            <ul class="main-nav">
                <li class="menu-item">
                    <span><a href="/">Home</a></span>
                </li>
                <li class="menu-item">
                    <span><a href="/portfolio.html">Portfolio</a></span>
                </li>
                <li class="menu-item">
                    <span><a href="/about.html">About</a></span>
                </li>
                <li class="menu-item">
                    <span><a href="/contact.html">Contact</a></span>
                </li>
            </ul>
        </nav>
    </div>
    <div id="fixed-menu">
        <nav>
            <a href="/" class="logo"><span class="first">mike-</span><span class="second">speight</span><span
                    class="third">.co.uk</span></a>
            <span id="menu-switch"><a><i class="icon icon-reorder"></i></a></span>
            <ul class="main-nav">
                <li class="menu-item">
                    <span><a href="/">Home</a></span>
                </li>
                <li class="menu-item">
                    <span><a href="/portfolio.html">Portfolio</a></span>
                </li>
                <li class="menu-item">
                    <span><a href="/about.html">About</a></span>
                </li>
                <li class="menu-item">
                    <span><a href="/contact.html">Contact</a></span>
                </li>
            </ul>
        </nav>
        <nav id="mobile">
            <ul class="mobile-nav">
                <li class="menu-item">
                    <span><a href="/">Home</a></span>
                </li>
                <li class="menu-item">
                    <span><a href="/portfolio.html">Portfolio</a></span>
                </li>
                <li class="menu-item">
                    <span><a href="/about.html">About</a></span>
                </li>
                <li class="menu-item">
                    <span><a href="/contact.html">Contact</a></span>
                </li>
            </ul>
        </nav>
    </div>

    <section id="container">
        <section class="main" id="contactContent">

            <?php

            // PHPMailer dependencies and configuration
            use PHPMailer\PHPMailer\PHPMailer;
            use PHPMailer\PHPMailer\Exception;

            require 'scripts/PHPMailer/src/Exception.php';
            require 'scripts/PHPMailer/src/PHPMailer.php';
            require 'scripts/PHPMailer/src/SMTP.php';

            $config = require __DIR__ . '/Private/mail-config.php';

            // Assign submitted form values
            $first_name = $_POST['first-name']; // required
            $last_name = $_POST['last-name']; // required
            $company = $_POST['company'] ?? ''; // not required
            $telephone = $_POST['telephone'] ?? ''; // not required
            $email_from = $_POST['email']; // required

            // Construct email subject
            if ($reason === "downloadCV") {
                $email_subject = "CV Download Request - " . $first_name . " " . $last_name;
            } else {
                $email_subject = "Website Enquiry - " . $first_name . " " . $last_name;
            }

            $comments = $_POST['free-text'] ?? ''; // not required

            // Initialise submission error handling
            $submission_error = false;
            $error_message = "";

            // Identify the originating form
            $return_page = ($form_source === 'cv-download')
                ? 'cv-download.html'
                : 'contact.html';
            // Validate email address and contact names
            $email_exp = '/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/';

            if (!preg_match($email_exp, $email_from)) {
                $error_message .= 'The Email Address you entered does not appear to be valid.<br />';
            }

            $string_exp = "/\A(?=.*\p{L})[\p{L}\p{M} .'’\p{Pd}]+\z/u";

            if (!preg_match($string_exp, $first_name)) {
                $error_message .= 'The First Name you entered does not appear to be valid.<br />';
            }

            if (!preg_match($string_exp, $last_name)) {
                $error_message .= 'The Last Name you entered does not appear to be valid.<br />';
            }

            // Display validation errors
            if ($security_error) {

                $submission_error = true;

                echo "<h3>Unable to process your request</h3>";
                echo "<p>Unfortunately, your submission could not be processed.</p>";
                echo "<p>Please return to the form and try again.</p>";

                echo "<p><a class='backBtn' href='" . $return_page .
                    "' onclick='if (history.length > 1) { history.back(); return false; }'>" .
                    "Back to form</a></p>";

            } elseif ($error_message !== '') {
                $submission_error = true;
                http_response_code(422);

                echo "<h3>Please check your submission</h3>";
                echo "<p>There are errors in the information you submitted:</p>";
                echo "<p>" . $error_message . "</p>";
                echo "<p>Please return to the form and correct these errors.</p>";
                echo "<p><a class='backBtn' href='" . $return_page . "'>Back to form</a></p>";
            }

            // Process valid submissions only
            if (!$submission_error) {

                // Construct email notification

                $form_names = [
                    'contact' => 'Contact Form',
                    'cv-download' => 'CV Download Form'
                ];

                $reason_names = [
                    'downloadCV' => 'CV Download Request',
                    'consultancy' => 'Consultancy Enquiry',
                    'agile' => 'Project Delivery or Agile Support',
                    'contract' => 'Contract or Freelance Opportunity',
                    'general' => 'General Enquiry'
                ];

                $email_message = "Website form submission\n\n";

                $email_message .= "Form Source: " . $form_names[$form_source] . "\n";
                $email_message .= "Reason: " . $reason_names[$reason] . "\n\n";

                $email_message .= "Contact Details\n";
                $email_message .= "------------------------------\n";
                $email_message .= "First Name: " . $first_name . "\n";
                $email_message .= "Last Name: " . $last_name . "\n";
                $email_message .= "Company: " . $company . "\n";
                $email_message .= "Email: " . $email_from . "\n";

                // Contact form information
                if ($form_source === 'contact') {
                    $email_message .= "Telephone: " . $telephone . "\n\n";
                    $email_message .= "Additional Information\n";
                    $email_message .= "------------------------------\n";
                    $email_message .= $comments . "\n";
                }

                // CV Download form information
                if ($form_source === 'cv-download') {
                    $email_message .= "\nRole Information\n";
                    $email_message .= "------------------------------\n";
                    $email_message .= "Specific Role: " . ucfirst($specific_role) . "\n";

                    if ($specific_role === 'yes') {
                        $email_message .= "Role Details: " . $role_details . "\n";
                    }
                }

                // Initialise PHPMailer
                $mail = new PHPMailer(true);

                try {

                    // Character encoding
                    $mail->CharSet = 'UTF-8';
                    $mail->Encoding = 'base64';

                    // SMTP configuration
                    $mail->isSMTP();
                    $mail->Host = 'smtp.hostinger.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = $config['smtp_user'];
                    $mail->Password = $config['smtp_pass'];
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    // Configure sender and recipient
                    $mail->setFrom('info@mike-speight.co.uk', 'Mike Speight Website');
                    $mail->addAddress('info@mike-speight.co.uk');

                    // Reply-to visitor
                    $mail->addReplyTo($email_from, $first_name . ' ' . $last_name);

                    // Email content
                    $mail->isHTML(false);
                    $mail->Subject = $email_subject;
                    $mail->Body = $email_message;

                    $mail->send();
                } catch (Exception $e) {
                    $submission_error = true;
                    http_response_code(500);

                    // Record technical error in the server log
                    error_log('Website form mail error: ' . $mail->ErrorInfo);

                    // Display a user-friendly error message
                    echo "<h3>Unable to process your request</h3>";
                    echo "<p>Unfortunately, your submission could not be processed at this time.</p>";
                    echo "<p>Please try again later or contact me directly at ";
                    echo "<a href='mailto:info@mike-speight.co.uk'>info@mike-speight.co.uk</a>.</p>";

                    echo "<p><a class='backBtn' href='" . $return_page . "'>Back to form</a></p>";
                }
            }

            // Display confirmation for successful submissions only
            if (!$submission_error) {
                if ($reason === "downloadCV") {
                    echo "<h3>Thank you. Your CV download is ready.</h3>";
                    echo "<p>You can download my latest CV using the link below.</p>";
                    echo "<p><a class='button' href='documents/mike-speight-cv.pdf' target='_blank'>Download Mike Speight CV</a></p>";
                } elseif ($reason === "consultancy") {
                    echo "<p>Thank you for your consultancy enquiry. I will review your message and respond as soon as possible.</p>";
                } elseif ($reason === "agile") {
                    echo "<p>Thank you for your enquiry regarding project delivery or Agile support. I will review your message and respond as soon as possible.</p>";
                } elseif ($reason === "contract") {
                    echo "<p>Thank you for your contract or freelance enquiry. I will review the details and respond as soon as possible.</p>";
                } elseif ($reason === "general") {
                    echo "<p>Thank you for your message. I will respond as soon as possible.</p>";
                } else {
                    echo "<p>Thank you for your enquiry. I will respond as soon as possible.</p>";
                }
            }
            ?>

            <ul>
                <li class="button-row">
                    <a id="backBtn" class="backBtn" href="index.html">
                        <i class="icon icon-home"></i>Home
                    </a>
                </li>
            </ul>

        </section>
        <section id="social-links">

            <ul>
                <li>
                    <a href="https://x.com/Mike_Speight" target="_blank" title="Visit me on X" class="x"><h4>X</h4>
                        <span>
                            <i class="icon-social icon-x">
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                                    <path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.64 7.584H.47l8.6-9.835L0 1.154h7.594l5.243 6.932 6.064-6.933zm-1.29 19.49h2.039L6.488 3.24H4.3z"/>
                                </svg>
                            </i>
                        </span>
                    </a>
                </li>

                <li>
                    <a href="https://www.facebook.com/mike.speight.14" target="_blank" title="Visit me on Facebook" class="facebook"><h4>facebook</h4>
                        <span><i class="icon-social icon-facebook"></i></span></a>
                </li>

                <li>
                    <a href="https://www.linkedin.com/in/mikespeight/" target="_blank" title="Visit me on Linkedin" class="linkedin"><h4>linkedin</h4>
                        <span><i class="icon-social icon-linkedin"></i></span></a>
                </li>

                <li>
                    <a href="https://www.instagram.com/mikespeight3453/" target="_blank" title="Visit my Instagram profile" class="instagram"><h4>Instagram</h4>
                        <span><i class="icon-social icon-instagram"></i></span></a>
                </li>

                <li>
                    <a href="mailto:info@mike-speight.co.uk?subject=enquiry from portfolio" class="mail"><h4>mail</h4>
                        <span><i class="icon-social icon-envelope"></i></span></a>
                </li>
            </ul>

        </section>
        <footer>
            <p>Mike Speight - <span>Senior IT Consultant &amp; Digital Delivery Professional</span></p>
            <p>&copy; <span id="copy"></span> Mike Speight. All rights reserved.</p>
            <p>Designed and developed by <a href="https://digitaldirection.co.uk/" target="_blank" rel="noopener">Digital Direction</a>.</p>
        </footer>
    </section>
</div>


</body>
</html>
<?php

// Flush the output buffer
ob_end_flush();
?>


