const produtos = {
  "vestido-renda": {
    nome: "VESTIDO RENDA ASSIMÉTRICA",
    preco: "R$ 239,90",
    imagem: "../img/image-vestido.webp",
    cores: [
      { nome: "Rosa claro", hex: "#e7c2cf" },
      { nome: "Off-white", hex: "#f2eee7" },
    ],
    indiceCorSelecionada: 1,
  },
  "regata": {
    nome: "REGATA COMFORT ATHLETIC",
    preco: "R$ 99,90",
    imagem: "../img/image-regata.webp",
    cores: [
      { nome: "Azul royal", hex: "#2255b0" },
      { nome: "Branco", hex: "#f7f7f5" },
    ],
  },
  "camiseta": {
    nome: "CAMISETA COMFORT COMMON GROUND",
    preco: "R$ 139,90",
    imagem: "../img/image-camiseta.webp",
    cores: [
      { nome: "Vinho", hex: "#743946" },
      { nome: "Off-white", hex: "#efede6" },
    ],
  },
  "saia-bordada": {
    nome: "SAIA BORDADA FLORAL",
    preco: "R$ 199,90",
    imagem: "../img/image-saia-bordada.webp",
    cores: [
      { nome: "Pêssego", hex: "#e8a07d" },
      { nome: "Off-white", hex: "#f2eee7" },
    ],
  },
  "blusa-corset": {
    nome: "BLUSA CORSET PEPLUM EM LAISE",
    preco: "R$ 139,90",
    imagem: "../img/image-corset.webp",
    cores: [
      { nome: "Off-white", hex: "#f2eee7" },
      { nome: "Preto", hex: "#171717" },
    ],
  },
  "short-brilho": {
    nome: "MINI SHORT BRILHOS DENIM",
    preco: "R$ 219,90",
    imagem: "../img/image-short-brilho.webp",
    cores: [
      { nome: "Off-white", hex: "#f2eee7" },
      { nome: "Preto", hex: "#171717" },
    ],
  },
  "bone": {
    nome: "BONÉ UNDER WATER",
    preco: "R$ 79,90",
    imagem: "../img/image-bone.webp",
    cores: [
      { nome: "Off-white", hex: "#f2eee7" },
      { nome: "Azul claro", hex: "#9bb9cb" },
    ],
  },
  "short-paete": {
    nome: "MICRO SHORT PAETÊ",
    preco: "R$ 139,90",
    imagem: "../img/image-short-paete.webp",
    cores: [
      { nome: "Preto", hex: "#171717" },
      { nome: "Prata", hex: "#c9c9c9" },
    ],
  },
  "jorts": {
    nome: "JORTS BAGGY DENIM VINTAGE",
    preco: "R$ 199,90",
    imagem: "../img/image-jorts.webp",
    cores: [
      { nome: "Jeans médio", hex: "#6b89a0" },
      { nome: "Jeans escuro", hex: "#344c62" },
    ],
  
  },
  "calca-wide": {
    nome: "CALÇA WIDE LEG COM FENDAS LATERAIS",
    preco: "R$ 239,90",
    imagem: "../img/image-calca-wide.webp",
    cores: [
      { nome: "Off-white", hex: "#f2eee7" },
      { nome: "Jeans médio", hex: "#6b89a0" },
    ],
  },
  "blusa-texturizada": {
    nome: "BLUSA FRENTE ÚNICA TEXTURIZADA",
    preco: "R$ 119,90",
    imagem: "../img/image-blusa-texturizada.webp",
    cores: [
      { nome: "Terracota", hex: "#ad6c54" },
      { nome: "Off-white", hex: "#f2eee7" },
    ],
    indiceCorSelecionada: 1,
  },
  "calca-barrel": {
    nome: "CALÇA BARREL JEANS VINTAGE",
    preco: "R$ 219,90",
    imagem: "../img/image-calca-barrel.webp",
    cores: [
      { nome: "Jeans claro", hex: "#91a9b8" },
      { nome: "Jeans escuro", hex: "#344c62" },
    ],
    indiceCorSelecionada: 1,
  },
  "saia-franzido": {
    nome: "SAIA COM FRANZIDO LATERAL",
    preco: "R$ 99,90",
    imagem: "../img/image-saia-franzido.webp",
    cores: [
      { nome: "Azul claro", hex: "#9bb9cb" },
      { nome: "Preto", hex: "#171717" },
    ],
  },
  "regata-torcido": {
    nome: "REGATA BUSTO TORCIDO EM POLIAMIDA",
    preco: "R$ 89,90",
    imagem: "../img/image-regata-torcido.webp",
    cores: [
      { nome: "Laranja", hex: "#f3a05d" },
      { nome: "Preto", hex: "#171717" },
    ],
  },
  "vestido-midi": {
    nome: "VESTIDO MIDI CETIM COM AMARRAÇÃO",
    preco: "R$ 279,90",
    imagem: "../img/image-vestido-midi.webp",
    cores: [
      { nome: "Prata", hex: "#c9c9c9" },
      { nome: "Preto", hex: "#171717" },
    ],
  },
  "vestido-assimetrico": {
    nome: "VESTIDO CURTO CHIFFON ASSIMÉTRICO",
    preco: "R$ 239,90",
    imagem: "../img/image-vestido-assimetrico.webp",
    cores: [
      { nome: "Azul-petróleo", hex: "#3d6970" },
      { nome: "Off-white", hex: "#f2eee7" },
    ],
    indiceCorSelecionada: 1,
  }
};

// Atenção: o nome aqui dentro precisa ser IGUAL ao id da sua div no HTML
const vitrine = document.getElementById("vitrine-novidades");
const categoriasComOrigem = new Set([
  "novidades",
  "feminino",
  "masculino",
  "jeans",
  "basicos",
]);
const nomeArquivoAtual = window.location.pathname
  .split("/")
  .pop()
  .replace(/\.html$/i, "")
  .toLowerCase();
const origemPagina = categoriasComOrigem.has(nomeArquivoAtual)
  ? nomeArquivoAtual
  : "";

if (vitrine) {
  for (let id in produtos) {
    const urlProduto = new URL("produto.html", window.location.href);
    urlProduto.searchParams.set("id", id);
    if (origemPagina) {
      urlProduto.searchParams.set("origem", origemPagina);
    }

    vitrine.innerHTML += `
      <div class="t1">
        <img src="${produtos[id].imagem}" alt="${produtos[id].nome}">
        <div class="tendencias_txt">
          <p>${produtos[id].nome}</p>
          <p>${produtos[id].preco}</p>
          <button type="submit" class="button" onclick="window.location.href='${urlProduto.href}'">
            <span> Compre agora</span>
          </button>
        </div>
      </div>
    `;
  }
}