<?php
/**
 * Geração de Fatura em HTML
 * Em produção: usar biblioteca como TCPDF ou Dompdf para gerar PDF real.
 */
function gerar_fatura_html(array $pedido): string {
    $num   = str_pad($pedido['id'], 6, '0', STR_PAD_LEFT);
    $data  = date('d/m/Y', strtotime($pedido['realizado_em']));
    $hora  = date('H:i',   strtotime($pedido['realizado_em']));
    $total = number_format($pedido['preco'], 2, ',', '.');

    return <<<HTML
<!DOCTYPE html><html lang="pt"><head><meta charset="UTF-8">
<title>Fatura #{$num}</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;font-size:13px;color:#222;background:#f4f4f4}
.fatura{max-width:680px;margin:30px auto;background:#fff;border-radius:10px;
        overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.1)}
.cab{background:linear-gradient(90deg,#023076,#1976d2);color:#fff;
     padding:28px 32px;display:flex;justify-content:space-between;align-items:center}
.cab h1{font-size:22px}.cab p{font-size:12px;opacity:.85;margin-top:4px}
.num-fatura{text-align:right}.num-fatura .num{font-size:20px;font-weight:bold}
.num-fatura .data{font-size:12px;opacity:.85}
.corpo{padding:28px 32px}
.secao{margin-bottom:22px}
.secao h3{color:#023076;font-size:13px;text-transform:uppercase;letter-spacing:.5px;
          border-bottom:2px solid #e0e0e0;padding-bottom:6px;margin-bottom:12px}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.campo label{font-size:11px;color:#888;display:block;margin-bottom:2px}
.campo span{font-weight:bold}
table{width:100%;border-collapse:collapse}
th{background:#f4f4f4;padding:10px 12px;text-align:left;font-size:12px;color:#555}
td{padding:10px 12px;border-bottom:1px solid #f0f0f0}
.total-row td{border-top:2px solid #1976d2;font-weight:bold;font-size:15px;color:#1976d2}
.badge{display:inline-block;background:#d4edda;color:#155724;
       padding:3px 10px;border-radius:12px;font-size:12px;font-weight:bold}
.rodape{background:#f8f8f8;padding:16px 32px;text-align:center;
        font-size:11px;color:#888;border-top:1px solid #eee}
.txn{font-size:11px;color:#888;margin-top:4px}
@media print{body{background:#fff}.fatura{box-shadow:none;margin:0}}
</style></head><body>
<div class="fatura">
  <div class="cab">
    <div><h1>Elizama Cosméticos</h1>
         <p>Elizamacosméticos@gmail.com | TEL: 928307439</p>
         <p>Luanda, Angola</p></div>
    <div class="num-fatura">
      <div class="num">FATURA #{$num}</div>
      <div class="data">{$data} às {$hora}</div>
      <span class="badge">✅ PAGO</span>
    </div>
  </div>
  <div class="corpo">
    <div class="secao"><h3>Dados do Cliente</h3>
      <div class="grid2">
        <div class="campo"><label>Nome</label><span>{$pedido['cliente_nome']}</span></div>
        <div class="campo"><label>E-mail</label><span>{$pedido['email']}</span></div>
        <div class="campo"><label>Endereço</label><span>{$pedido['endereco']}</span></div>
        <div class="campo"><label>Pagamento</label><span>{$pedido['metodo_pag']}</span></div>
      </div>
    </div>
    <div class="secao"><h3>Detalhes do Pedido</h3>
      <table><thead><tr>
        <th>Produto</th><th>Categoria</th><th style="text-align:right">Preço</th>
      </tr></thead><tbody>
        <tr>
          <td>{$pedido['produto_nome']}</td>
          <td>{$pedido['categoria']}</td>
          <td style="text-align:right">{$total} kz</td>
        </tr>
        <tr class="total-row">
          <td colspan="2">Total</td>
          <td style="text-align:right">{$total} kz</td>
        </tr>
      </tbody></table>
    </div>
    <div class="txn">ID Transação: {$pedido['transacao_id']}</div>
  </div>
  <div class="rodape">
    Obrigado pela sua compra! | Este documento é comprovativo de pagamento.<br>
    Elizama Cosméticos © 2026
  </div>
</div></body></html>
HTML;
}
