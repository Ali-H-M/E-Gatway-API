<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="styles/callback.css">
    <link rel="stylesheet" href="styles/navbar.css">
    <link rel="stylesheet" href="styles/footer.css">

    <title>Bab AlBahrain</title>
</head>

<body>

    <!-- Navbar Start -->
    <?php require 'element/navbar.php'; ?>
    <!-- Navbar End -->

    <div class="main-content">
        <div class="payment-container">
            <?php
            require_once 'update.php';
            require_once './secret/config.php';

            if (isset($_GET['payment_id']) && isset($_GET['calculated_hash'])) {

                $payment_id = $_GET['payment_id'];
                $unique_id = $Personal_unique_id;
                $hash = $Personal_hash;

                $url = 'https://www.test.gate-e.com/api/getpayment.php';
                $data = [
                    'unique_id' => $unique_id,
                    'hash' => $hash,
                    'payment_id' => $payment_id
                ];

                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
                $response = curl_exec($ch);
                curl_close($ch);

                $result = json_decode($response, true);

                echo "<div class='payment-container'>";

                if (isset($result['status']) && $result['status'] === 'completed') {
                    echo "<h2 class='status-heading'>Payment Completed</h2>";

                    echo "<div class='payment-card'>";
                    echo "<h2>Payment Details</h2>";
                    echo "<ul class='payment-list'>";
                    echo "<li><strong>Amount:</strong> " . htmlspecialchars($result['amount']) . " " . htmlspecialchars($result['currency']) . "</li>";
                    echo "<li><strong>Transaction ID:</strong> " . htmlspecialchars($result['transaction_id']) . "</li>";
                    echo "<li><strong>Invoice ID:</strong> " . htmlspecialchars($result['invoice_id']) . "</li>";
                    echo "<li><strong>Payment Date:</strong> " . htmlspecialchars($result['creation_date']) . "</li>";
                    echo "<li><strong>Email:</strong> " . htmlspecialchars($result['email']) . "</li>";
                    echo "<li><strong>Mobile:</strong> " . htmlspecialchars($result['mobile']) . "</li>";
                    echo "<li><strong>Status:</strong> " . htmlspecialchars($result['status']) . "</li>";
                    echo "</ul>";
                    // echo "<a href='/Bab Albahrain' class='back-button'>Return to Home</a>";
                    echo "</div>";

                    $updateResult = updatePaymentStatus($payment_id, 1, $unique_id, $hash);
                } else {
                    echo "<h2 class='status-failed'>Payment Did Not Complete</h2>";

                    if (isset($result['status'])) {
                        echo "<div class='payment-card'>";
                        echo "<h2>Payment Details</h2>";
                        echo "<ul class='payment-list'>";

                        echo "<li><strong>Amount:</strong> " . htmlspecialchars($result['amount']) . " " . htmlspecialchars($result['currency']) . "</li>";
                        echo "<li><strong>Transaction ID:</strong> " . htmlspecialchars($result['transaction_id']) . "</li>";
                        echo "<li><strong>Invoice ID:</strong> " . htmlspecialchars($result['invoice_id']) . "</li>";
                        echo "<li><strong>Payment Date:</strong> " . htmlspecialchars($result['creation_date']) . "</li>";
                        echo "<li><strong>Email:</strong> " . htmlspecialchars($result['email']) . "</li>";
                        echo "<li><strong>Mobile:</strong> " . htmlspecialchars($result['mobile']) . "</li>";
                        echo "<li><strong>Status:</strong> " . htmlspecialchars($result['status']) . "</li>";

                        echo "</ul>";
                        echo "</div>";

                        $updateResult = updatePaymentStatus($payment_id, 0, $unique_id, $hash);
                    }

                }

                echo "</div>";
            } else {
                echo "<div class='alert-error'>Error: No payment ID received</div>";
            }
            ?>
        </div>
    </div>

    <!-- Footer -->
    <?php require 'element/footer.php'; ?>
    <!-- Footer End -->

</body>

</html>