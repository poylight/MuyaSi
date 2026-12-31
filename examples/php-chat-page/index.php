<?php
/* A complete chat page of your own design. The secret key stays on the server.
   Run: MUYASI_SECRET=msk_... php -S localhost:8000 */
session_start();
function muyasi(string $action, array $data = []): array {
    $c = curl_init("https://chat.muyalink.com/api.php?a=$action");
    curl_setopt_array($c, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20,
        CURLOPT_HTTPHEADER => ["Content-Type: application/json", "X-Api-Key: " . getenv("MUYASI_SECRET")],
        CURLOPT_POSTFIELDS => json_encode((object) $data)]);
    return json_decode((string) curl_exec($c), true) ?: ["ok" => false, "error" => "NETWORK"];
}
$ask = is_string($_POST["text"] ?? null) ? trim($_POST["text"]) : "";
$log = $_SESSION["log"] ?? [["muyaSi", muyasi("hello")["welcome"] ?? "Hello!"]];
if ($ask !== "") {
    $r = muyasi("ask", ["text" => $ask, "prev" => $_SESSION["prev"] ?? "", "user" => session_id()]);
    $log[] = ["You", $ask];
    $log[] = ["muyaSi", $r["ok"] ? $r["text"] : "Please try again (" . $r["error"] . ")"];
    $_SESSION["prev"] = $ask;
}
$_SESSION["log"] = array_slice($log, -30);
?>
<!doctype html>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Chat</title>
<?php foreach ($log as [$who, $text]): ?>
<p><b><?= $who ?>:</b> <?= nl2br(htmlspecialchars($text)) ?></p>
<?php endforeach ?>
<form method="post"><input name="text" maxlength="400" required autofocus> <button>Send</button></form>
