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

// Replace these with your actual Cashfree App ID and Secret Key (recommended for live security)
$appId = !empty($input["appId"]) ? $input["appId"] : "YOUR_CASHFREE_APP_ID";
$secretKey = !empty($input["secretKey"]) ? $input["secretKey"] : "YOUR_CASHFREE_SECRET_KEY";

// Automatically switch between Sandbox and Production based on Admin mode
$isLive = isset($input["mode"]) && strtoupper($input["mode"]) === "LIVE";
$url = $isLive ? "https://api.cashfree.com/pg/orders" : "https://sandbox.cashfree.com/pg/orders";

if ($appId === "YOUR_CASHFREE_APP_ID" || $secretKey === "YOUR_CASHFREE_SECRET_KEY") {
    http_response_code(400);
    echo json_encode([
        "message" => "Please enter your Cashfree App ID and Secret Key in the Admin Portal or inside create-order.php."
    ]);
    exit();
}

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
if ($response === false) {
    http_response_code(500);
    echo json_encode(["message" => "cURL Error: " . curl_error($ch)]);
    curl_close($ch);
    exit();
}

curl_close($ch);
echo $response;
?>