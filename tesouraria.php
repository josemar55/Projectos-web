<?php
require_once "verificar_sessao.php";
verificarSessao(["tesoureiro", "admin"]);

header("Content-Type: application/json");
require_once "conexao.php";

$acao = $_GET["acao"] ?? $_POST["acao"] ?? "";

if ($acao === "listar") {
    $estado = $_GET["estado"] ?? "todos";
    $pesquisa = $_GET["pesquisa"] ?? "";

    $sql = "SELECT b.id, b.referencia_pagamento, b.metodo_pagamento, b.valor_total,
                   b.quantidade, b.estado, b.data_viagem, b.criado_em,
                   u.nome AS cliente, u.email,
                   r.origem, r.destino, r.hora_partida
            FROM bilhetes b
            JOIN utilizadores u ON b.utilizador_id = u.id
            JOIN rotas r ON b.rota_id = r.id
            WHERE 1=1";

    $params = [];
    $tipos  = "";

    if ($estado !== "todos") {
        $sql .= " AND b.estado = ?";
        $params[] = $estado;
        $tipos   .= "s";
    }

    if (!empty($pesquisa)) {
        $sql .= " AND (u.nome LIKE ? OR b.referencia_pagamento LIKE ? OR u.email LIKE ?)";
        $like = "%" . $pesquisa . "%";
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $tipos   .= "sss";
    }

    $sql .= " ORDER BY b.criado_em DESC";

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($tipos, ...$params);
    }
    $stmt->execute();
    $resultado = $stmt->get_result();

    $dados = [];
    while ($row = $resultado->fetch_assoc()) {
        $dados[] = $row;
    }

    echo json_encode(["sucesso" => true, "dados" => $dados]);
    $stmt->close();

} elseif ($acao === "confirmar") {
    $id = intval($_POST["id"] ?? 0);

    if ($id <= 0) {
        echo json_encode(["sucesso" => false, "mensagem" => "ID inválido."]);
        exit();
    }

    $stmt = $conn->prepare("UPDATE bilhetes SET estado = 'confirmado' WHERE id = ? AND estado = 'pendente'");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(["sucesso" => true, "mensagem" => "Pagamento confirmado. Bilhete emitido."]);
    } else {
        echo json_encode(["sucesso" => false, "mensagem" => "Bilhete não encontrado ou já processado."]);
    }

    $stmt->close();

} elseif ($acao === "rejeitar") {
    $id = intval($_POST["id"] ?? 0);

    if ($id <= 0) {
        echo json_encode(["sucesso" => false, "mensagem" => "ID inválido."]);
        exit();
    }

    $stmt = $conn->prepare("UPDATE bilhetes SET estado = 'rejeitado' WHERE id = ? AND estado = 'pendente'");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(["sucesso" => true, "mensagem" => "Pagamento rejeitado."]);
    } else {
        echo json_encode(["sucesso" => false, "mensagem" => "Bilhete não encontrado ou já processado."]);
    }

    $stmt->close();

} elseif ($acao === "estatisticas") {
    $hoje = date("Y-m-d");

    $stats = [];

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM bilhetes WHERE estado = 'pendente'");
    $stmt->execute();
    $stats["pendentes"] = $stmt->get_result()->fetch_assoc()["total"];
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM bilhetes WHERE estado = 'confirmado' AND DATE(criado_em) = ?");
    $stmt->bind_param("s", $hoje);
    $stmt->execute();
    $stats["confirmados_hoje"] = $stmt->get_result()->fetch_assoc()["total"];
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM bilhetes WHERE estado = 'rejeitado' AND DATE(criado_em) = ?");
    $stmt->bind_param("s", $hoje);
    $stmt->execute();
    $stats["rejeitados_hoje"] = $stmt->get_result()->fetch_assoc()["total"];
    $stmt->close();

    $stmt = $conn->prepare("SELECT COALESCE(SUM(valor_total), 0) AS total FROM bilhetes WHERE estado = 'confirmado' AND DATE(criado_em) = ?");
    $stmt->bind_param("s", $hoje);
    $stmt->execute();
    $stats["total_hoje"] = $stmt->get_result()->fetch_assoc()["total"];
    $stmt->close();

    echo json_encode(["sucesso" => true, "dados" => $stats]);

} else {
    echo json_encode(["sucesso" => false, "mensagem" => "Acção inválida."]);
}

$conn->close();
?>
