<?php
function updatePaymentStatus($payment_id, $processed, $unique_id, $hash)
{
    $url = 'https://www.test.gate-e.com/api/updatepayment.php';
    $data = [
        'unique_id' => $unique_id,
        'hash' => $hash,
        'payment_id' => $payment_id,
        'processed' => $processed
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}

?>