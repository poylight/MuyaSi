<?php
function muyasi(string $action, array $data = []): array {
    $c = curl_init("https://chat.muyalink.com/api.php?a=$action");
    curl_setopt_array($c, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_HTTPHEADER => ["Content-Type: application/json", "X-Api-Key: " . getenv("MUYASI_SECRET")],
        CURLOPT_POSTFIELDS => json_encode((object) $data),
    ]);
    $answer = json_decode((string) curl_exec($c), true);
    return $answer ?: ["ok" => false, "error" => "NETWORK"];
}

$r = muyasi("ask", ["text" => "ዋጋው ስንት ነው?"]);
echo $r["ok"] ? $r["text"] : $r["error"];
