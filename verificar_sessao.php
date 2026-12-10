<?php
session_start();

function verificarSessao($tiposPermitidos = []) {
    if (!isset($_SESSION["utilizador_id"])) {
        header("Location: login.html");
        exit();
    }

    if (!empty($tiposPermitidos) && !in_array($_SESSION["utilizador_tipo"], $tiposPermitidos)) {
        if ($_SESSION["utilizador_tipo"] === "cliente") {
            header("Location: index.html");
        } else {
            header("Location: tesouraria.html");
        }
        exit();
    }
}
?>
