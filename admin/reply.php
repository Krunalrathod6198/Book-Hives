<?php
include "adminheader.php";
include "db_connection.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id     = $_POST['id'];
    $email  = $_POST['email'];
    $reply  = $_POST['reply'];

    // Update replied status in the database
    $stmt = $conn->prepare("UPDATE messages SET replied = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // Load PHPMailer classes
    require 'C:\xampp\htdocs\Book_Hives\admin\php mail\PHPMailer.php';
    require 'C:\xampp\htdocs\Book_Hives\admin\php mail\SMTP.php';
    require 'C:\xampp\htdocs\Book_Hives\admin\php mail\Exception.php';

    $to = $email;
    $from = "krunalrathod1234567@gmail.com";
    $fromName = "Book Hives";

    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $from;
        $mail->Password   = 'loap pcjc ikew miof'; // App-specific password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Email headers
        $mail->setFrom($from, $fromName);
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = "Reply from BookHives.com";

        // ✅ Styled HTML email content
        $mail->Body = '
        <div style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">
            <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 10px; 
                        box-shadow: 0 4px 12px rgba(0,0,0,0.1); overflow: hidden;">
                
                <div style="background-color: #7F9497; color: white; padding: 20px; text-align: center;">
                    <h2 style="margin: 0;">BookHives Support</h2>
                </div>

                <div style="padding: 20px; color: #333;">
                    <p>Hello,</p>
                    <p>We have received your message and here is our response:</p>

                    <div style="background-color: #f1f1f1; padding: 15px; margin: 15px 0; 
                                border-left: 5px solid #7F9497;">
                        ' . nl2br(htmlspecialchars($reply)) . '
                    </div>

                    <p>If you have any further questions or need more help, feel free to reply.</p>
                </div>

                <div style="background-color: #eee; padding: 15px; text-align: center; color: #777;">
                    <p style="margin: 0;">&copy; ' . date("Y") . ' BookHives.com | All rights reserved.</p>
                </div>
            </div>
        </div>';

        // Send email
        $mail->send();

        header("Location: answer.php");
        exit;

    } catch (Exception $e) {
        echo "<script>alert('Error sending email: Please check the recipient email address.');</script>";
    }
}
?>
