<?php
$TOKEN = getenv("BOT_TOKEN");

if (!$TOKEN) {
    http_response_code(500);
    exit("Bot token missing");
}

$input = json_decode(file_get_contents("php://input"), true);
$message = $input["message"] ?? [];
$chat_id = $message["chat"]["id"] ?? null;
$text = trim($message["text"] ?? "");

if ($chat_id && $text === "/start") {
    $keyboard = [
        "inline_keyboard" => [
            [
                ["text" => "📝 Register Now", "url" => "https://flashpay.co.in/register"]
            ],
            [
                ["text" => "📢 Official Channel", "url" => "https://t.me/FlashPayoffcial"]
            ],
            [
                ["text" => "💬 Customer Support", "url" => "https://t.me/FlashZoyA"]
            ]
        ]
    ];

    $reply = [
        "chat_id" => $chat_id,
        "text" => "🎉 Welcome to FLASH PAY OFFICIAL!\n\nWelcome! Join our official channel for updates and contact our support team for assistance.",
        "reply_markup" => $keyboard
    ];

    $url = "https://api.telegram.org/bot" . $TOKEN . "/sendMessage";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($reply));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}

http_response_code(200);
echo "OK";
