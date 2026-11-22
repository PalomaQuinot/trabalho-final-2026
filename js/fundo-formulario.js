const urlAnteriorArmazenada = sessionStorage.getItem("pagina-anterior-login");
const urlAnteriorInformada = new URLSearchParams(window.location.search).get(
  "paginaAnterior"
);

function obterUrlSegura(url) {
  if (!url) {
    return null;
  }

  try {
    const endereco = new URL(url, window.location.href);
    const ehPaginaHtml = endereco.pathname.toLowerCase().endsWith(".html");

    if (
      endereco.origin !== window.location.origin ||
      endereco.pathname === window.location.pathname ||
      !ehPaginaHtml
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
  obterUrlSegura(urlAnteriorArmazenada) ||
  obterUrlSegura(document.referrer) ||
  new URL("../index.html", window.location.href).href;

const formularioCadastro = document.querySelector(
  'form[action*="cadastro.php"]'
);
if (formularioCadastro) {
  const campoPaginaAnterior = document.createElement("input");
  campoPaginaAnterior.type = "hidden";
  campoPaginaAnterior.name = "paginaAnterior";
  campoPaginaAnterior.value = urlPaginaAnterior;
  formularioCadastro.append(campoPaginaAnterior);
}

const fundo = document.createElement("iframe");
fundo.className = "fundo-login-iframe";
fundo.src = urlPaginaAnterior;
fundo.title = "Página anterior";
fundo.tabIndex = -1;
fundo.setAttribute("aria-hidden", "true");
document.body.insertBefore(fundo, document.body.firstChild);
document.body.classList.add("login-com-fundo");

const linkFechar = document.querySelector(".login-imagem a");
if (linkFechar) {
  linkFechar.href = urlPaginaAnterior;
}

const botaoCadastro = document.querySelector(".cadastre-se input");
if (botaoCadastro) {
  botaoCadastro.type = "button";
  botaoCadastro.onclick = () => {
    const urlCadastro = new URL("cadastro.html", window.location.href);
    urlCadastro.searchParams.set("paginaAnterior", urlPaginaAnterior);
    window.location.assign(urlCadastro.href);
  };
}
