<?php
session_start();
header("Content-Type: application/json");
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["sucesso" => false, "mensagem" => "Pedido inválido."]);
    exit();
}

$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

if (empty($email) || empty($senha)) {
    echo json_encode(["sucesso" => false, "mensagem" => "Preencha todos os campos."]);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["sucesso" => false, "mensagem" => "Email inválido."]);
    exit();
}

$stmt = $conn->prepare("SELECT id, nome, senha, tipo FROM utilizadores WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo json_encode(["sucesso" => false, "mensagem" => "Email ou senha incorrectos."]);
    exit();
}

$utilizador = $resultado->fetch_assoc();

if (!password_verify($senha, $utilizador["senha"])) {
    echo json_encode(["sucesso" => false, "mensagem" => "Email ou senha incorrectos."]);
    exit();
}

$_SESSION["utilizador_id"]   = $utilizador["id"];
$_SESSION["utilizador_nome"] = $utilizador["nome"];
$_SESSION["utilizador_email"] = $email;
$_SESSION["utilizador_tipo"] = $utilizador["tipo"];

$redirecionamento = "index.html";
if ($utilizador["tipo"] === "tesoureiro" || $utilizador["tipo"] === "admin") {
    $redirecionamento = "tesouraria.html";
}

echo json_encode([
    "sucesso" => true,
    "nome" => $utilizador["nome"],
    "tipo" => $utilizador["tipo"],
    "redirecionar" => $redirecionamento
]);

$stmt->close();
$conn->close();
?>
