<?php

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

?>
<!doctype html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <!--<meta name="viewport" content="width=device-width, initial-scale=1.0">-->
    <meta content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=yes" name="viewport">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Mike Speight | Senior IT Consultant & Agile Delivery Professional</title>
    <meta name="description" content="Contact Mike Speight regarding IT consultancy, Agile delivery, Scrum, UX/UI architecture, SEO, digital strategy and contract or consultancy opportunities.">

    <link type="image/x-icon" href="assets/images/favicon.ico?" rel="icon">

    <!-- Google webmaster tools meta tag DO NOT REMOVE -->
    <meta name="google-site-verification" content="DFziy1QnQYQdvfn4rC4yOmOuS1_naBC15bHg29oLLJ8" />

    <link href="css/styles.css" rel="stylesheet" />
    <link href="css/animate.css" rel="stylesheet" />
    <link href="css/flexslider.css" rel="stylesheet" />
    <link href="css/jquery.sidr.light.css" rel="stylesheet" />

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
            <a href="/" class="logo"><span class="first">mike-</span><span class="second">speight</span><span class="third">.co.uk</span></a>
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
            <a href="/" class="logo"><span class="first">mike-</span><span class="second">speight</span><span class="third">.co.uk</span></a>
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

           use PHPMailer\PHPMailer\PHPMailer;
           use PHPMailer\PHPMailer\Exception;

           require 'scripts/PHPMailer/src/Exception.php';
           require 'scripts/PHPMailer/src/PHPMailer.php';
           require 'scripts/PHPMailer/src/SMTP.php';

           /* echo "form-mail.php loaded<br>";
           echo "PHPMailer files loaded<br>"; */

           $config = require __DIR__ . '/Private/mail-config.php';

           /* echo "mail-config.php loaded<br>"; */



            if(isset($_POST['email'])) {

                // Honeypot validation
                if (
                    !isset($_POST['enquiry_code']) ||
                    !is_string($_POST['enquiry_code']) ||
                    trim($_POST['enquiry_code']) !== ''
                ) {
                    exit;
                }
                 
               $email_to = "info@mike-speight.co.uk";
                 
                $email_subject = "Website Enquiry - mike-speight.co.uk";
                 
                 
                function died($error) {
                    // your error code can go here
                    echo "<p>We are very sorry, but there were error(s) found with the form you submitted.</p> ";
                    echo "<p>These errors appear below.</p><br />";
                    echo $error."<br /><br />";
                    echo "<p>Please go back and fix these errors.</p><br />";
                    echo "<a class='backBtn' href='contact.html'>Back</a>";
                    die();
                }
                 
                // validation expected data exists
                if(!isset($_POST['first-name']) || !isset($_POST['last-name']) || !isset($_POST['email']) || !isset($_POST['reason'])) {
                    died('We are sorry, but there appears to be a problem with the form you submitted.');       
                }
                 
                $first_name = $_POST['first-name']; // required
                $last_name = $_POST['last-name']; // required
                $company = $_POST['company'] ?? ''; // not required
                $telephone = $_POST['telephone'] ?? ''; // not required
                $email_from = $_POST['email']; // required
                $reason = $_POST['reason']; // required

                if ($reason == "downloadCV") {
                    $email_subject = "CV Download Request - " . $first_name . " " . $last_name;
                } else {
                    $email_subject = "Website Enquiry - " . $first_name . " " . $last_name;
                }

                $comments = $_POST['free-text'] ?? ''; // not required
                 
                $error_message = "";

                $email_exp = '/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/';

                if(!preg_match($email_exp,$email_from)) {
                  $error_message .= 'The Email Address you entered does not appear to be valid.<br />';
                }

                $string_exp = "/^[A-Za-z .'-]+$/";

                if(!preg_match($string_exp,$first_name)) {
                  $error_message .= 'The First Name you entered does not appear to be valid.<br />';
                }

                if(!preg_match($string_exp,$last_name)) {
                  $error_message .= 'The Last Name you entered does not appear to be valid.<br />';
                }

                if(strlen($error_message) > 0) {
                  died($error_message);
                }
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

               $email_message .= "Form Source: ".$form_names[$form_source]."\n";
               $email_message .= "Reason: ".$reason_names[$reason]."\n\n";

               $email_message .= "Contact Details\n";
               $email_message .= "------------------------------\n";
               $email_message .= "First Name: ".$first_name."\n";
               $email_message .= "Last Name: ".$last_name."\n";
               $email_message .= "Company: ".$company."\n";
               $email_message .= "Email: ".$email_from."\n";

               // Contact form information
               if ($form_source === 'contact') {

                   $email_message .= "Telephone: ".$telephone."\n\n";
                   $email_message .= "Additional Information\n";
                   $email_message .= "------------------------------\n";
                   $email_message .= $comments."\n";
               }

               // CV Download form information
               if ($form_source === 'cv-download') {

                   $email_message .= "\nRole Information\n";
                   $email_message .= "------------------------------\n";
                   $email_message .= "Specific Role: ".ucfirst($specific_role)."\n";

                   if ($specific_role === 'yes') {
                       $email_message .= "Role Details: ".$role_details."\n";
                   }
               }
                 
                 
            // create PHPMailer email
            $mail = new PHPMailer(true);

            try {

                // SMTP configuration
                $mail->isSMTP();
                $mail->Host       = 'smtp.hostinger.com';
                $mail->SMTPAuth   = true;
                $mail->Username = $config['smtp_user'];
                $mail->Password = $config['smtp_pass'];
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                // Sender & recipient
                $mail->setFrom('info@mike-speight.co.uk', 'Mike Speight Website');
                $mail->addAddress('info@mike-speight.co.uk');

                // Reply-to visitor
                $mail->addReplyTo($email_from, $first_name . ' ' . $last_name);

                // Content and character encoding
                $mail->CharSet  = 'UTF-8';
                $mail->Encoding = 'base64';
                $mail->isHTML(false);
                $mail->Subject  = $email_subject;
                $mail->Body     = $email_message;

                $mail->send();

            } catch (Exception $e) {

                // Record technical error in the server log
                error_log('Website form mail error: ' . $mail->ErrorInfo);

                // Display a user-friendly error message
                echo "<h3>Unable to process your request</h3>";
                echo "<p>Unfortunately, your submission could not be processed at this time.</p>";
                echo "<p>Please try again later or contact me directly at ";
                echo "<a href='mailto:info@mike-speight.co.uk'>info@mike-speight.co.uk</a>.</p>";

                // Return to the originating form
                $return_page = ($form_source === 'cv-download')
                    ? 'cv-download.html'
                    : 'contact.html';

                echo "<p><a class='backBtn' href='".$return_page."'>Back to form</a></p>";

                exit;
            }
            ?>

            <?php 
              if ($reason == "downloadCV") {
                  echo "<h3>Thank you. Your CV download is ready.</h3>";
                  echo "<p>You can download my latest CV using the link below.</p>";
                  echo "<p><a class='button' href='documents/mike-speight-cv.pdf' target='_blank'>Download Mike Speight CV</a></p>";
              } elseif ($reason == "consultancy") {
                  echo "<p>Thank you for your consultancy enquiry. I will review your message and respond as soon as possible.</p>";
              } elseif ($reason == "agile") {
                  echo "<p>Thank you for your enquiry regarding project delivery or Agile support. I will review your message and respond as soon as possible.</p>";
              } elseif ($reason == "contract") {
                  echo "<p>Thank you for your contract or freelance enquiry. I will review the details and respond as soon as possible.</p>";
              } elseif ($reason == "general") {
                  echo "<p>Thank you for your message. I will respond as soon as possible.</p>";
              } else {
                  echo "<p>Thank you for your enquiry. I will respond as soon as possible.</p>";
              }
            ?>

             
            <!-- place your own success html below -->
             
            <!--<p>Thank you for contacting us. We will be in touch with you very soon.</p>-->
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
                                <span><i class="icon-social fa-brands fa-x-twitter"></i></span>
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
                                <span><i class="icon-social fa-brands fa-instagram"></i></span></a>
                        </li>

                        <li>
                            <a href="mailto:info@mike-speight.co.uk?subject=enquiry from portfolio" class="mail"><h4>mail</h4>
                                <span><i class="icon-social icon-envelope"></i></span></a>
                        </li>
                    </ul>

                </section>
        <footer>
            <p>Mike Speight - <span>Senior IT Consultant & Digital Delivery Professional</span> - &copy; <span id="copy" style="font-size:100%; color: #333;"></span> mike-speight.co.uk</p>
        </footer>
    </section>
</div>
<script>
    (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
        (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
            m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
    })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

    ga('create', 'UA-8402917-5', 'mike-speight.co.uk');
    ga('send', 'pageview');

</script>

</body>
</html>
<?php
}
die();
?>
 

