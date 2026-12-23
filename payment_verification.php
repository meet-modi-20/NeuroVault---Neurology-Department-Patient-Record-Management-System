<?php

require_once 'session.php';
require_once 'connect.php';
require_once 'razorpay_config.php';
require_once 'vendor/autoload.php';

use Razorpay\Api\Api;

header('Content-Type: application/json');

checkRole('Receptionist');

$transactionStarted = false;

try {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request.');
    }

    // Patient details
    $name = trim($_POST['fullName'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $age = (int)($_POST['age'] ?? 0);
    $dob = $_POST['dob'] ?? '';
    $blood = $_POST['bloodGroup'] ?? '';
    $mobile = trim($_POST['mobile'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $emergency = trim($_POST['emergency'] ?? '');

    // Doctor and room details
    $doctor = (int)($_POST['doctorId'] ?? 0);
    $room = trim($_POST['allocatedRoom'] ?? 'OPD Room 101');

    // Registration charges
    $regFee = (float)($_POST['regFee'] ?? 0);
    $fileFee = (float)($_POST['fileFee'] ?? 0);

    // Razorpay response
    $orderId = $_POST['razorpay_order_id'] ?? '';
    $paymentId = $_POST['razorpay_payment_id'] ?? '';
    $signature = $_POST['razorpay_signature'] ?? '';

    // Validate patient details
    if (
        $name === '' ||
        $gender === '' ||
        $dob === '' ||
        $mobile === '' ||
        $address === '' ||
        $emergency === '' ||
        $doctor <= 0
    ) {
        throw new Exception('Please fill all required patient details.');
    }

    if ($regFee < 0 || $fileFee < 0) {
        throw new Exception('Invalid registration fees.');
    }

    if (
        empty($orderId) ||
        empty($paymentId) ||
        empty($signature)
    ) {
        throw new Exception('Invalid Razorpay payment details.');
    }

    $total = round($regFee + $fileFee, 2);

    if ($total <= 0) {
        throw new Exception('Payment amount must be greater than zero.');
    }

    // Verify Razorpay payment
    $api = new Api($keyId, $keySecret);

    $api->utility->verifyPaymentSignature([
        'razorpay_order_id' => $orderId,
        'razorpay_payment_id' => $paymentId,
        'razorpay_signature' => $signature
    ]);

    // Check captured payment and amount
    $payment = $api->payment->fetch($paymentId);

    if (
        $payment['order_id'] != $orderId ||
        $payment['status'] != 'captured' ||
        (int)$payment['amount'] != (int)round($total * 100)
    ) {
        throw new Exception('Payment verification failed.');
    }

    // Start database transaction
    mysqli_begin_transaction($con);
    $transactionStarted = true;

    // Generate patient UID
    $result = mysqli_query($con, "SELECT COUNT(*) AS total FROM patients");

    $count = (int)mysqli_fetch_assoc($result)['total'] + 1;

    $patientUid = "NEUR-" . date('Y') . "-" .
                  str_pad($count, 4, "0", STR_PAD_LEFT);

    // Insert patient
    $query = "INSERT INTO patients
    (patient_uid, full_name, gender, age, dob, blood_group,
     mobile_number, address, emergency_contact)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($con, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "sssisssss",
        $patientUid,
        $name,
        $gender,
        $age,
        $dob,
        $blood,
        $mobile,
        $address,
        $emergency
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Unable to register patient.');
    }

    $patientId = mysqli_insert_id($con);
    mysqli_stmt_close($stmt);

    // Create first visit
    $query = "INSERT INTO patient_visits
    (patient_id, visit_number, status, receptionist_id,
     doctor_id, allocated_room)
    VALUES (?, 1, 'Registered', ?, ?, ?)";

    $stmt = mysqli_prepare($con, $query);

    $recepId = (int)$_SESSION['id'];

    mysqli_stmt_bind_param(
        $stmt,
        "iiis",
        $patientId,
        $recepId,
        $doctor,
        $room
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Unable to create patient visit.');
    }

    $visitId = mysqli_insert_id($con);
    mysqli_stmt_close($stmt);

    // Generate receipt
    $result = mysqli_query($con, "SELECT COUNT(*) AS total FROM payments");

    $count = (int)mysqli_fetch_assoc($result)['total'] + 1;

    $receipt = "REC" . date('Y') . "-" .
               str_pad($count, 4, "0", STR_PAD_LEFT);

    // Save registration payment
    $paymentMode = 'UPI';

    $query = "INSERT INTO payments
    (patient_id, visit_id, receipt_number, registration_fee,
     file_charge, total_amount, payment_mode, collected_by)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($con, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "iisdddsi",
        $patientId,
        $visitId,
        $receipt,
        $regFee,
        $fileFee,
        $total,
        $paymentMode,
        $recepId
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Unable to save payment.');
    }

    mysqli_stmt_close($stmt);

    // Commit transaction
    mysqli_commit($con);
    $transactionStarted = false;

    // Activity log
    logActivity(
        $recepId,
        'Register Patient',
        "Registered $name ($patientUid) through Razorpay. Receipt: $receipt"
    );

    echo json_encode([
        'success' => true,
        'receipt' => $receipt
    ]);

} catch (Throwable $e) {

    if ($transactionStarted) {
        mysqli_rollback($con);
    }

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>