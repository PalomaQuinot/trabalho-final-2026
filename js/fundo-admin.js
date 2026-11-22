(() => {
  if (window.self !== window.top) {
    return;
  }

  const urlScript = document.currentScript.src;
  const raizProjeto = new URL("../", urlScript);
  const urlAtual = new URL(window.location.href);
  const urlAnteriorInformada = urlAtual.searchParams.get("paginaAnterior");
  const paginasPhpPermitidas = [
    new URL("php/lista.php", raizProjeto).pathname,
    new URL("php/edita.php", raizProjeto).pathname,
  ];

  function obterUrlSegura(url) {
    if (!url) {
      return null;
    }

    try {
      const endereco = new URL(url, urlAtual);
      const caminho = endereco.pathname.toLowerCase();
      const paginaPermitida =
        caminho.endsWith(".html") ||
        paginasPhpPermitidas.includes(endereco.pathname);

      if (
        endereco.origin !== urlAtual.origin ||
        !endereco.pathname.startsWith(raizProjeto.pathname) ||
        endereco.pathname === urlAtual.pathname ||
        !paginaPermitida
      ) {
        return null;
      }

      return endereco.href;
    } catch (erro) {
      console.error("Não foi possível determinar a página anterior.", erro);
      return null;
    }
  }

  const urlPaginaAnterior =
    obterUrlSegura(urlAnteriorInformada) ||
    obterUrlSegura(document.referrer) ||
    new URL("index.html", raizProjeto).href;

  document
    .querySelectorAll('a[href*="edita.php"], a[href*="deleta_ok.php"]')
    .forEach((link) => {
      const urlAcao = new URL(link.href, urlAtual);
      urlAcao.searchParams.set("paginaAnterior", urlPaginaAnterior);
      link.href = urlAcao.href;
    });

  const formularioCadastro = document.querySelector(
    'form[action="../html/cadastro.html"]'
  );
  if (formularioCadastro) {
    const urlCadastro = new URL(formularioCadastro.action, urlAtual);
    urlCadastro.searchParams.set("paginaAnterior", urlPaginaAnterior);
    formularioCadastro.action = urlCadastro.href;
  }

  const formularioEdicao = document.querySelector(
    'form[action="edita_ok.php"]'
  );
  if (formularioEdicao) {
    const campoPaginaAnterior = document.createElement("input");
    campoPaginaAnterior.type = "hidden";
    campoPaginaAnterior.name = "paginaAnterior";
    campoPaginaAnterior.value = urlPaginaAnterior;
    formularioEdicao.append(campoPaginaAnterior);
  }

  const botaoLista = document.querySelector(
    '.admin-edita input[type="button"][value="Lista de Usuários"]'
  );
  if (botaoLista) {
    botaoLista.onclick = () => {
      const urlLista = new URL("lista.php", urlAtual);
      urlLista.searchParams.set("paginaAnterior", urlPaginaAnterior);
      window.location.assign(urlLista.href);
    };
  }

  const fundo = document.createElement("iframe");
  fundo.className = "fundo-admin-iframe";
  fundo.src = urlPaginaAnterior;
  fundo.title = "Página anterior";
  fundo.tabIndex = -1;
  fundo.setAttribute("aria-hidden", "true");

  const escurecimento = document.createElement("div");
  escurecimento.className = "fundo-admin-escurecimento";
  escurecimento.setAttribute("aria-hidden", "true");

  document.body.insertBefore(escurecimento, document.body.firstChild);
  document.body.insertBefore(fundo, escurecimento);
  document.body.classList.add("admin-com-fundo");

  const linkFechar = document.createElement("a");
  linkFechar.className = "admin-fechar";
  linkFechar.href = urlPaginaAnterior;
  linkFechar.setAttribute("aria-label", "Voltar à página anterior");
  linkFechar.title = "Voltar à página anterior";

  const imagemFechar = document.createElement("img");
  imagemFechar.src = new URL("../img/x.png", urlScript).href;
  imagemFechar.alt = "";
  linkFechar.append(imagemFechar);

  const conteudoAdmin = document.querySelector(
    ".admin-lista .div1, .admin-edita .card-edicao"
  );
  if (conteudoAdmin) {
    conteudoAdmin.append(linkFechar);
  }
})();
