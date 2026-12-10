<?php
$host     = "localhost";
$usuario  = "root";
$senha    = "";
$base     = "xm_transportes";

$conn = new mysqli($host, $usuario, $senha, $base);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["sucesso" => false, "mensagem" => "Erro ao ligar à base de dados."]);
    exit();
}

$conn->set_charset("utf8");
?>
