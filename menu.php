<?php
// Requer session_start() antes de incluir
$pagina_atual = basename($_SERVER['PHP_SELF']);

$total_carrinho = 0;
if (isset($_SESSION['cliente_id'])) {
    require_once __DIR__ . "/conexao.php";
    // CORRIGIDO: prepared statement (antes usava interpolação directa)
    $stmt = $conn->prepare(
        "SELECT COALESCE(SUM(quantidade), 0) FROM carrinho WHERE cliente_id = ?"
    );
    $stmt->bind_param("i", $_SESSION['cliente_id']);
    $stmt->execute();
    $stmt->bind_result($total_carrinho);
    $stmt->fetch();
    $stmt->close();
    $total_carrinho = (int)$total_carrinho;
}
?>
<header class="menu">
    <h1 class="logo">Elizama Cosméticos</h1>
    <nav>
        <a href="index.php"    class="<?= $pagina_atual==='index.php'    ?'nav-ativo':'' ?>">Início</a>
        <a href="produtos.php" class="<?= $pagina_atual==='produtos.php' ?'nav-ativo':'' ?>">Produtos</a>
        <?php if (isset($_SESSION['cliente_id'])): ?>
            <a href="carrinho.php" class="<?= $pagina_atual==='carrinho.php' ?'nav-ativo':'' ?>">
                🛒 Carrinho<?= $total_carrinho>0
                    ? " <span class='badge-cart'>{$total_carrinho}</span>" : '' ?>
            </a>
            <a href="minha_conta.php" class="<?= $pagina_atual==='minha_conta.php' ?'nav-ativo':'' ?>">Minha Conta</a>
            <a href="index.php?logout=1">Sair</a>
        <?php else: ?>
            <a href="login.php"   class="<?= $pagina_atual==='login.php'   ?'nav-ativo':'' ?>">Login</a>
            <a href="sign_up.php"><button class="link">SIGN UP</button></a>
        <?php endif; ?>
    </nav>
</header>
