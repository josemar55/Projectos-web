<?php
// ── Conexão ───────────────────────────────────────────────────────
$host  = "localhost";
$dbuser = "root";
$dbpass = "";
$banco = "elizama_db";

$conn = new mysqli($host, $dbuser, $dbpass, $banco);
if ($conn->connect_error) {
    error_log("DB error: " . $conn->connect_error);
    die("Erro de ligação. Tente novamente mais tarde.");
}
$conn->set_charset("utf8mb4");

// ── Funções CSRF ──────────────────────────────────────────────────
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="'
         . htmlspecialchars(csrf_token()) . '">';
}

function csrf_verificar(): void {
    $post  = $_POST['csrf_token']    ?? '';
    $token = $_SESSION['csrf_token'] ?? '';
    if (empty($post) || !hash_equals($token, $post)) {
        http_response_code(403);
        die("Pedido inválido. Recarregue a página e tente novamente.");
    }
}
