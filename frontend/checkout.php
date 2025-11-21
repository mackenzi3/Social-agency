<>{ /*?php
   $backend_url = 'https://your-render-service-name.onrender.com/api/initiate-payment'; // Replace with your Render URL after deployment
   $type = isset($_GET['type']) && $_GET['type'] === 'custom' ? 'custom' : 'batch';
   $amount = $type === 'batch' ? 50 : 100;
   
   if ($_SERVER['REQUEST_METHOD'] === 'POST') {
       $whatsapp = $_POST['whatsapp'] ?? '';
       $order_id = uniqid('order_');
       $description = $type === 'batch' ? 'Batch of 20 Social Media Accounts' : 'Custom Account Request';
   
       $data = json_encode([
           'amount' =*/ } $amount,
        'description' => $description,
        'phone' => $whatsapp,
        'orderId' => $order_id,
        'type' => $type
    ]);

    $ch = curl_init($backend_url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    if (!empty($result['redirect_url'])) {
        header('Location: ' . $result['redirect_url']);
        exit;
    } else {
        echo '<p style={{ color: "red" }}>Payment initiation failed: ' . ($result['error'] ?? 'Unknown error') . '</p>';
    }
}
?>




    <meta charSet="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Checkout | Social-Agency</title>
    <style>{`
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        header {
            background-color: #333;
            color: white;
            padding: 15px 0;
            text-align: center;
        }
        .container {
            width: 60%;
            margin: 20px auto;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        .btn {
            background-color: #007BFF;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    `}</style>


    <header>
        <h1>Checkout - Social-Agency</h1>
        <p>Complete your purchase below</p>
    </header>
    <div className="container">
        <h2>{ /*?php echo $type === 'batch' ? 'Batch Purchase (50 KSH)' : 'Custom Request (100 KSH)'; ?*/ }</h2>
        <form method="POST" action="">
            <input type="hidden" name="type" value="<?php echo $type; ?>" />
            <div className="form-group">
                <label htmlFor="whatsapp">WhatsApp Number (for updates)</label>
                <input type="text" id="whatsapp" name="whatsapp" required placeholder="+254xxxxxxxxx" />
            </div>
            { /*?php if ($type === 'custom'): ?*/ }
                <div className="form-group">
                    <label htmlFor="username">Target Username</label>
                    <input type="text" id="username" name="username" required placeholder="Enter the username" />
                </div>
                <div className="form-group">
                    <label htmlFor="platform">Platform</label>
                    <select id="platform" name="platform" required>
                        <option value="instagram">Instagram</option>
                        <option value="tiktok">TikTok</option>
                        <option value="facebook">Facebook</option>
                    </select>
                </div>
            { /*?php endif; ?*/ }
            <button type="submit" className="btn">Pay Now</button>
        </form>
    </div>

</>