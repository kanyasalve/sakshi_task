<?php
// Include PHPMailer files
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

// Only use full class names without "use"
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $course  = htmlspecialchars($_POST['course']);
    $message = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'axolotls.tb@gmail.com';
        $mail->Password   = 'wivh nhok mkxv ivht';  
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;

        // Sender & recipient
        $mail->setFrom('axolotls.tb@gmail.com', 'Website Form');
        $mail->addAddress('sakshi.axolotls@gmail.com'); 

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'New Popup Form Submission';
        $mail->Body    = "
            <h3>New Form Submission</h3>
            <p><b>Name:</b> $name</p>
            <p><b>Email:</b> $email</p>
            <p><b>Course:</b> $course</p>
            <p><b>Message:</b> $message</p>
        ";

        $mail->send();
        echo "✅ Thank you $name, your message has been sent!";
    } catch (PHPMailer\PHPMailer\Exception $e) {
        echo "❌ Message could not be sent. Mailer Error: " . $mail->ErrorInfo;
    }
}
?>
