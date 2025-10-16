<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid or missing JSON input']);
    exit;
}

switch ($action) {
    case 'buySnack':
        $snack = trim($input['snack'] ?? '');
        $price = floatval($input['price'] ?? 0);
        $cash = floatval($input['cash'] ?? 0);
        $quantity = intval($input['quantity'] ?? 0);

        if ($snack === '' || $price <= 0 || $cash <= 0 || $quantity <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Please provide valid inputs.']);
            exit;
        }

        $total = $price * $quantity;

        if ($cash < $total) {
            http_response_code(400);
            echo json_encode(['error' => "Insufficient cash. Total is ₱$total."]);
            exit;
        }

        $change = $cash - $total;

        echo json_encode([
            'success' => true,
            'message' => "You bought $quantity piece(s) of $snack for ₱$total.",
            'change' => number_format($change, 2)
        ]);
        exit;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
        exit;
}