<?php
session_start();
header("Content-Type: application/json");
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["sucesso" => false, "mensagem" => "Pedido inválido."]);
    exit();
}

$nome  = trim($_POST["nome"]  ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"]      ?? "";

if (empty($nome) || empty($email) || empty($senha)) {
    echo json_encode(["sucesso" => false, "mensagem" => "Preencha todos os campos."]);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["sucesso" => false, "mensagem" => "Email inválido."]);
    exit();
}

if (strlen($senha) < 6) {
    echo json_encode(["sucesso" => false, "mensagem" => "A senha deve ter pelo menos 6 caracteres."]);
    exit();
}

$stmt = $conn->prepare("SELECT id FROM utilizadores WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(["sucesso" => false, "mensagem" => "Este email já está registado."]);
    exit();
}

$stmt->close();

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO utilizadores (nome, email, senha) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nome, $email, $senhaHash);

if ($stmt->execute()) {
    echo json_encode(["sucesso" => true]);
} else {
    echo json_encode(["sucesso" => false, "mensagem" => "Erro ao criar conta. Tente novamente."]);
}

$stmt->close();
$conn->close();
?>
