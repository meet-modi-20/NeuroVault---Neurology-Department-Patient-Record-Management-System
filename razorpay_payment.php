<?php

require 'session.php';
require 'connect.php';
require 'razorpay_config.php';
require 'vendor/autoload.php';

checkRole('Receptionist');

header('Content-Type: application/json');

use Razorpay\Api\Api;
try
{
    if($_SERVER['REQUEST_METHOD'] != 'POST')
    {
        throw new Exception('Invalid request.');
    }

    $regFee = (float)($_POST['regFee'] ?? 0);
    $fileFee = (float)($_POST['fileFee'] ?? 0);

    if($regFee < 0 || $fileFee < 0)
    {
        throw new Exception('Invalid registration fees.');
    }

    $amount = (int) round(($regFee + $fileFee) * 100);

    if($amount <= 0)
    {
        throw new Exception('Payment amount must be greater than zero.');
    }
    $api = new Api($keyId, $keySecret);
    $order = $api->order->create(['receipt' => 'REG_' . time(),'amount' => $amount,'currency' => 'INR']);

    echo json_encode(['success' => true,'order_id' => $order['id'],'amount' => $amount,'key_id' => $keyId]);

    }

    catch(Throwable $e)
    {
        http_response_code(400);
        echo json_encode(['success' => false,'message' => $e->getMessage()]);
    }
?>