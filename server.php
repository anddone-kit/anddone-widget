<?php

// Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("Access-Control-Allow-Origin: *"); // Or restrict to specific domain like http://localhost:4300
    header("Access-Control-Allow-Methods: POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
    header("Access-Control-Max-Age: 86400"); // Cache preflight response for 1 day
    http_response_code(204); // No Content
    exit;
}

// CORS headers for actual requests
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");


// Load environment variables
$env = parse_ini_file('.env');
$APP_PORT = $env['APP_PORT'] ?? 4200;
$API_KEY = $env['API_KEY'];
$APP_KEY = $env['APP_KEY'];
$ANDDONE_API = rtrim($env['ANDDONE_API'], '/');



// Handle the POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $input = json_decode(file_get_contents("php://input"), true);

    $amount = $input['amount'] ?? null;
    $title = $input['title'] ?? null;
    $expiresIn = $input['expiresIn'] ?? null;

    if (!$amount || !$title || !$expiresIn) {
        http_response_code(400);
        echo json_encode(["error" => "Missing required fields."]);
        exit;
    }

    $payload = json_encode([
        "amount" => $amount,
        "title" => $title,
        "ExpiresIn" => $expiresIn,
        "intent" => [
            "paymentTypes" => ["DebitCard", "CreditCard", "ACH"]
        ]
    ]);

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "$ANDDONE_API/secure/paymentintents");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "x-app-key: $APP_KEY",
        "x-api-key: $API_KEY",
        "Content-Type: application/json",
        "Origin: http://localhost:4200"
    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

    $response = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err) {
        http_response_code(500);
        echo json_encode(["error" => "cURL Error: $err"]);
    } else {
        $responseData = json_decode($response, true);
        echo json_encode([
            "paymentIntentToken" => $responseData['paymentToken'] ?? null
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode(["error" => "Only POST method is allowed."]);
}
