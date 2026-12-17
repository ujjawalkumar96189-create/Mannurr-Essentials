<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$input = json_decode(file_get_contents("php://input"), true);

// Replace these with your actual Cashfree App ID and Secret Key
$appId = "YOUR_CASHFREE_APP_ID";
$secretKey = "YOUR_CASHFREE_SECRET_KEY";

// Use https://sandbox.cashfree.com/pg/orders for testing
$url = "https://api.cashfree.com/pg/orders";

$phone = preg_replace('/\D/', '', $input["customerPhone"] ?? "9999999999");
if (strlen($phone) < 10) {
    $phone = "9999999999";
}

$payload = [
    "order_id" => $input["orderId"] ?? ("MNR_" . time()),
    "order_amount" => floatval($input["amount"] ?? 1),
    "order_currency" => "INR",
    "customer_details" => [
        "customer_id" => $phone,
        "customer_name" => $input["customerName"] ?? "Customer",
        "customer_email" => $input["customerEmail"] ?? "help@manurrindia.com",
        "customer_phone" => $phone
    ],
    "order_meta" => [
        "return_url" => "https://manurrindia.com/?order_id={order_id}"
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "x-api-version: 2023-08-01",
    "x-client-id: " . $appId,
    "x-client-secret: " . $secretKey
]);

$response = curl_exec($ch);
curl_close($ch);
echo $response;
?>