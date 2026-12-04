
<?php
$BOT_TOKEN = getenv("BOT_TOKEN");
$ADMIN_ID = getenv("ADMIN_ID");
$CHANNEL = "@FlashPayoffcial";

function telegram($method, $data) {
    global $BOT_TOKEN;

    $ch = curl_init("https://api.telegram.org/bot".$BOT_TOKEN."/".$method);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_RETURNTRANSFER => true
    ]);
    $result = curl_exec($ch);
    curl_close($ch);

    return json_decode($result, true);
}

$update = json_decode(file_get_contents("php://input"), true);
$message = $update["message"] ?? null;

if (!$message) exit;

$chat_id = $message["chat"]["id"];
$user_id = (string)$message["from"]["id"];
$text = trim($message["text"] ?? "");

if ($text == "/start") {
    telegram("sendMessage", [
        "chat_id" => $chat_id,
        "text" => "🚀 Welcome to FlashPay!\n\nOfficial FlashPay Bot.",
        "reply_markup" => json_encode([
            "inline_keyboard" => [
                [
                    ["text" => "Register Now", "url" => "https://flashpay.co.in/register"]
                ],
                [
                    ["text" => "Official Channel", "url" => "https://t.me/FlashPayoffcial"]
                ],
                [
                    ["text" => "Customer Support", "url" => "https://t.me/FlashZoyA"]
                ]
            ]
        ])
    ]);
    exit;
}

if (preg_match('/^\/help(?:@\w+)?$/', $text)) {
    telegram("sendMessage", [
        "chat_id" => $chat_id,
        "text" => "📌 Available Commands:\n\n/post Your message - Channel par post karein\n/help - Help"
    ]);
    exit;
}

if (preg_match('/^\/post(?:@\w+)?(?:\s|$)/', $text)) {

    if ($user_id !== (string)$ADMIN_ID) {
        telegram("sendMessage", [
            "chat_id" => $chat_id,
            "text" => "⛔ You are not authorized."
        ]);
        exit;
    }

    $post_text = preg_replace('/^\/post(?:@\w+)?\s*/', '', $text, 1);

    if ($post_text === "") {
        telegram("sendMessage", [
            "chat_id" => $chat_id,
            "text" => "Please write your message after /post."
        ]);
        exit;
    }

    $result = telegram("sendMessage", [
        "chat_id" => $CHANNEL,
        "text" => $post_text
    ]);

    telegram("sendMessage", [
        "chat_id" => $chat_id,
        "text" => !empty($result["ok"])
            ? "✅ Successfully posted in FlashPay Channel!"
            : "❌ Post failed. Please check bot admin permission."
    ]);
}
?>
