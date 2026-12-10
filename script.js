function mostrarErro(mensagem) {
    let caixa = document.getElementById("erro-login");
    if (!caixa) {
        caixa = document.createElement("div");
        caixa.id = "erro-login";
        caixa.style.cssText = "background:#FEE2E2;border:1px solid #FCA5A5;color:#991B1B;padding:12px 16px;border-radius:8px;font-size:13px;margin-bottom:16px;";
        const btn = document.querySelector(".btn-entrar");
        btn.parentNode.insertBefore(caixa, btn);
    }
    caixa.textContent = mensagem;
    caixa.style.display = "block";
}

function esconderErro() {
    const caixa = document.getElementById("erro-login");
    if (caixa) caixa.style.display = "none";
}

function setBotaoCarregando(estado) {
    const btn = document.querySelector(".btn-entrar");
    if (!btn) return;
    btn.disabled = estado;
    btn.textContent = estado ? "A entrar…" : "Entrar na Conta →";
}

function login() {
    esconderErro();

    const email = document.getElementById("email").value.trim();
    const senha = document.getElementById("senha").value;

    setBotaoCarregando(true);

    const dados = new FormData();
    dados.append("email", email);
    dados.append("senha", senha);

    fetch("login.php", {
        method: "POST",
        body: dados
    })
    .then(res => res.json())
    .then(resposta => {
        if (resposta.sucesso) {
            window.location.href = resposta.redirecionar;
        } else {
            setBotaoCarregando(false);
            mostrarErro(resposta.mensagem);
        }
    })
    .catch(() => {
        setBotaoCarregando(false);
        mostrarErro("Erro de ligação. Verifique se o XAMPP está activo.");
    });
}

function logout() {
    window.location.href = "logout.php";
}
