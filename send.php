<?php
$product = $_POST['product'];
$email   = $_POST['email'];
$name    = $_POST['name'];

$webhook_url = "https://discord.com/api/webhooks/1404648786013192272/guUJZo3E9QG7CReTCzTlHuFmPYi8z4f4R8z9tlSljMs1EvD_cGKKmqHN8fPqPryGS6gH";

$data = [
    "content" => "**طلب جديد 🎉**\n".
                 "📦 المنتج: $product\n".
                 "👤 الاسم: $name\n".
                 "📧 الإيميل: $email"
];

$json_data = json_encode($data);

$ch = curl_init($webhook_url);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-type: application/json']);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_exec($ch);
curl_close($ch);

echo "تم إرسال الطلب 🚀";
?>
