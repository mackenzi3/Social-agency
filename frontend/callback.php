<?php
// Handle payment callback from Pesapal
if ($_SERVER['REQUEST_METHOD'] === 'GET' || $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_GET; // Pesapal may send data via GET or POST depending on setup
    // Log or process callback data (in a real setup, verify with Pesapal API)
    file_put_contents('payment_callback.log', json_encode($data) . PHP_EOL, FILE_APPEND);
    echo "Payment callback received. Status: " . ($data['status'] ?? 'Unknown');
    // Optionally redirect user or show confirmation
    // header('Location: index.php?payment=success');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Callback</title>
</head>
<body>
    <h1>Processing Payment...</h1>
    <p>We have received your payment details. You will be redirected shortly.</p>
</body>
</html>