<?php
include_once('../general.php');


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $validations = [
            'contact_us' => ['name', 'phone', 'inquiry',],
            'client_form' => ['name', 'phone','company_name','email'],
            'transporter_form' => ['name', 'phone', 'city', 'vehicle'],
            'inquiry_form' => ['name', 'phone', 'phone', 'shipment_type', 'vehicle_type', 'weight', 'address_pick_up', 'address_dropof_up'],
        ];
        $formName = $_POST['form_name'];
        $validations = !empty($formName) ? $validations[$formName] : [];
        if (count($validations)) {
            $form = $_POST;
            unset($form['form_name']);
            $validationErr = [];
            foreach ($validations as $value) {
                if (!isset($form[$value]) || empty(htmlspecialchars($form[$value]))) {
                    $validationErr[$value] = [ucfirst($value) . ' is required'];
                }
            }
            if (count($validationErr) > 0) {
                http_response_code(401);
                echo json_encode(['success' => false, 'error' => 'Please fill the form properly', 'validations' => $validationErr]);
                exit;
            }
        } else {
            http_response_code(401);
            echo json_encode(['success' => false, 'error' => 'Invalid request.']);
            exit;
        }
    } catch (\Throwable $th) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Failed to send your request. Please try again later.']);
        die();
    }
    try {
        $mail = new PHPMailer(true);
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = $_ENV['MAIL_HOST'];
        $mail->SMTPAuth   = $_ENV['MAIL_AUTH'];
        $mail->Username   = $_ENV['MAIL_USERNAME'];
        $mail->Password   = $_ENV['MAIL_PASSWORD'];
        $mail->SMTPSecure = $_ENV['MAIL_SMTP'];
        $mail->Port       = $_ENV['MAIL_PORT'];
        // Email Settings
        $mail->setFrom('loadkaroo@gmail.com', 'Load Karoo');
        $mail->addAddress('loadkaroo@gmail.com', 'Load Karoo'); // Add recipient
        $mail->Subject = '[WEB] New Form Submit - ' . ucfirst(str_replace("_", " ", $formName));
        $message = "";
        foreach ($form as $key => $value) {
            $message .= ucfirst($key) . ": " . htmlspecialchars($value) . "<br />";
        }
        $mail->Body    = $message;
        $mail->AltBody = 'This is the plain text version of the email content.';
        $mail->send();
        echo json_encode(['success' => true, 'message' => 'Your request has been sent successfully.']);
        return;
    } catch (\Throwable $th) {
        echo '2';
        dd($th);
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Failed to send your request. Please try again later.']);
        die();
    }
} else {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Invalid request.']);
    die();
}
