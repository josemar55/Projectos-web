<?php
/**
 * Simulador Multicaixa Express
 * AVISO: Este módulo é exclusivamente para demonstração académica.
 * Nenhum débito real é efectuado. Em produção, substituir pela API
 * real da EMIS / Multicaixa Express.
 */
function multicaixa_simular_pagamento(int $pedido_id, float $valor, string $telefone): array {
    // Simula latência de rede
    usleep(300000); // 0.3s

    // Em demo: sempre aprovado
    $transacao_id = 'MCX-' . strtoupper(bin2hex(random_bytes(6)));

    return [
        'pago'         => true,
        'transacao_id' => $transacao_id,
        'pedido_id'    => $pedido_id,
        'valor'        => $valor,
        'telefone'     => $telefone,
        'timestamp'    => date('Y-m-d H:i:s'),
        'aviso'        => 'SIMULAÇÃO — sem débito real',
    ];
}
