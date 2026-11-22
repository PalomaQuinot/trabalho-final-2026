const botaoEntrar = document.querySelector(".button-entrar");

document.addEventListener(
  "click",
  (evento) => {
    const alvo = evento.target instanceof Element ? evento.target : null;
    const botaoLogin = alvo && alvo.closest(".button-entrar");

    if (botaoLogin && botaoLogin.dataset.autenticado !== "true") {
      sessionStorage.setItem("pagina-anterior-login", window.location.href);
    }
  },
  true
);

if (botaoEntrar) {
  const urlScriptUsuario = document.currentScript.src;
  const endpointSessao = new URL("../php/sessao.php", urlScriptUsuario);

  fetch(endpointSessao, { credentials: "same-origin" })
    .then((resposta) => {
      if (!resposta.ok) {
        throw new Error(`Falha ao consultar a sessão: ${resposta.status}`);
      }

      return resposta.json();
    })
    .then((sessao) => {
      if (typeof sessao.nome !== "string" || !sessao.nome.trim()) {
        return;
      }

      if (window.self === window.top) {
        sessionStorage.removeItem("pagina-anterior-login");
      }

      const textoBotao = botaoEntrar.querySelector("span");
      if (textoBotao) {
        textoBotao.textContent = sessao.nome;
      }

      botaoEntrar.removeAttribute("onclick");
      botaoEntrar.type = "button";
      botaoEntrar.dataset.autenticado = "true";

      const containerConta = botaoEntrar.closest(".entrar");
      if (!containerConta) {
        return;
      }

      const menuConta = document.createElement("div");
      menuConta.className = "menu-conta";
      menuConta.id = "menu-conta";
      menuConta.hidden = true;

      if (sessao.administrador === true) {
        const linkLista = document.createElement("a");
        linkLista.className = "menu-conta-lista";
        linkLista.href = new URL("../php/lista.php", urlScriptUsuario).href;
        linkLista.textContent = "Lista de cadastros";
        menuConta.append(linkLista);
      }

      const formularioSair = document.createElement("form");
      formularioSair.method = "post";
      formularioSair.action = new URL(
        "../php/logout.php",
        urlScriptUsuario
      ).href;

      const botaoSair = document.createElement("button");
      botaoSair.type = "submit";
      botaoSair.textContent = "Sair da conta";

      formularioSair.append(botaoSair);
      menuConta.append(formularioSair);
      containerConta.append(menuConta);

      botaoEntrar.setAttribute("aria-controls", menuConta.id);
      botaoEntrar.setAttribute("aria-expanded", "false");

      const fecharMenu = () => {
        menuConta.hidden = true;
        botaoEntrar.setAttribute("aria-expanded", "false");
      };

      botaoEntrar.addEventListener("click", () => {
        menuConta.hidden = !menuConta.hidden;
        botaoEntrar.setAttribute("aria-expanded", String(!menuConta.hidden));
      });

      document.addEventListener("click", (evento) => {
        if (!containerConta.contains(evento.target)) {
          fecharMenu();
        }
      });

      document.addEventListener("keydown", (evento) => {
        if (evento.key === "Escape" && !menuConta.hidden) {
          fecharMenu();
          botaoEntrar.focus();
        }
      });
    })
    .catch((erro) => {
      console.error("Não foi possível carregar o usuário conectado.", erro);
    });
}
