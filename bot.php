<?php
$token = "8461393104:AAFL4_x5DKsOlPkG2M6j1wABEhHBFEhOA0Y";
$api = "https://api.telegram.org/bot$token/";

$update = json_decode(file_get_contents("php://input"), true);
if (!isset($update["message"])) exit;

$chat_id = $update["message"]["chat"]["id"];
$text = strtolower(trim($update["message"]["text"]));

sendMessage($chat_id, handleMessage($text));

function sendMessage($chat_id, $message) {
    global $api;
    $ch = curl_init($api . "sendMessage");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, [
        "chat_id" => $chat_id,
        "text" => $message
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}

function handleMessage($text) {
    if ($text === "/start") {
        return "👋 Welcome to RemoteRise Hiring Bot\n\n".
               "📌 Position: Chat Operator (Remote)\n\n".
               "Reply with:\n1 Apply\n2 Job Details";
    }
    if ($text === "1" || $text === "apply") {
        return "📝 Send your details in ONE message:\nFull Name:\nCountry:\nAge:\nLaptop/PC:\nInternet:\nCan work 8 hours?";
    }
    if ($text === "2" || $text === "job details") {
        return "📄 Job Details:\n- Fully Remote\n- Day or Night shifts\n- Laptop/PC required\n- Strong internet\n- Valid ID\n- 8 hours availability";
    }
    return "✅ Application received. Thank you.";
}
