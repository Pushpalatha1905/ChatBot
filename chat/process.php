<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    echo "Session error";
    exit;
}

$user_id = $_SESSION['user_id'];
$message = trim($_POST['message'] ?? '');

if (empty($message)) {
    echo "Empty message";
    exit;
}

$api_key = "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"; // Replace with your actual OpenRouter key

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://openrouter.ai/api/v1/chat/completions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);

$data = [
    "model" => "mistralai/mistral-7b-instruct",
    "messages" => [
        ["role" => "system", "content" => "You are Mary, a helpful assistant who only answers questions related to computer system repair. If the question is not related to computer repair, politely reply: 'Sorry, I can only help with computer system repair-related queries.'"],
        ["role" => "user", "content" => $message]
    ]
];

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $api_key",
    "HTTP-Referer: http://localhost",
    "X-Title: ChatbotPHP"
]);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo "Curl error: " . curl_error($ch);
    curl_close($ch);
    exit;
}

curl_close($ch);

$result = json_decode($response, true);
if (isset($result['choices'][0]['message']['content'])) {
    $reply = trim($result['choices'][0]['message']['content']);

    $stmt = $conn->prepare("INSERT INTO messages (user_id, message, response) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $message, $reply);
    $stmt->execute();

    echo $reply;
} else {
    echo "OpenRouter error: " . $response;
}
?>
