const produtos = {
  "vestido-renda": {
    nome: "VESTIDO RENDA ASSIMÉTRICA",
    preco: "R$ 239,90",
    imagem: "../img/image-vestido.webp",
    descricao: "Vestido curto em renda com barra assimétrica, decote em V e alças finas ajustáveis."
  },
  "regata": {
    nome: "REGATA COMFORT ATHLETIC",
    preco: "R$ 99,90",
    imagem: "../img/image-regata.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  },
  "camiseta": {
    nome: "CAMISETA COMFORT COMMON GROUND",
    preco: "R$ 139,90",
    imagem: "../img/image-camiseta.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  },
  "saia-bordada": {
    nome: "SAIA BORDADA FLORAL",
    preco: "R$ 199,90",
    imagem: "../img/image-saia-bordada.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  },
  "blusa-corset": {
    nome: "BLUSA CORSET PEPLUM EM LAISE",
    preco: "R$ 139,90",
    imagem: "../img/image-corset.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  },
  "short-brilho": {
    nome: "MINI SHORT BRILHOS DENIM",
    preco: "R$ 219,90",
    imagem: "../img/image-short-brilho.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  },
  "bone": {
    nome: "BONÉ UNDER WATER",
    preco: "R$ 79,90",
    imagem: "../img/image-bone.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  },
  "short-paete": {
    nome: "MICRO SHORT PAETÊ",
    preco: "R$ 139,90",
    imagem: "../img/image-short-paete.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  },
  "jorts": {
    nome: "JORTS BAGGY DENIM VINTAGE",
    preco: "R$ 199,90",
    imagem: "../img/image-jorts.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  
  },
  "calca-wide": {
    nome: "CALÇA WIDE LEG COM FENDAS LATERAIS",
    preco: "R$ 239,90",
    imagem: "../img/image-calca-wide.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  },
  "blusa-texturizada": {
    nome: "BLUSA FRENTE ÚNICA TEXTURIZADA",
    preco: "R$ 119,90",
    imagem: "../img/image-blusa-texturizada.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  },
  "calca-barrel": {
    nome: "CALÇA BARREL JEANS VINTAGE",
    preco: "R$ 219,90",
    imagem: "../img/image-calca-barrel.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  },
  "saia-franzido": {
    nome: "SAIA COM FRANZIDO LATERAL",
    preco: "R$ 99,90",
    imagem: "../img/image-saia-franzido.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  },
  "regata-torcido": {
    nome: "REGATA BUSTO TORCIDO EM POLIAMIDA",
    preco: "R$ 89,90",
    imagem: "../img/image-regata-torcido.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  },
  "vestido-midi": {
    nome: "VESTIDO MIDI CETIM COM AMARRAÇÃO",
    preco: "R$ 279,90",
    imagem: "../img/image-vestido-midi.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  },
  "vestido-assimetrico": {
    nome: "VESTIDO CURTO CHIFFON ASSIMÉTRICO",
    preco: "R$ 239,90",
    imagem: "../img/image-vestido-assimetrico.webp",
    descricao: "Jaqueta jeans 100% algodão com lavagem média e bolsos frontais."
  }
};

// Atenção: o nome aqui dentro precisa ser IGUAL ao id da sua div no HTML
const vitrine = document.getElementById("vitrine-novidades");

for (let id in produtos) {
  vitrine.innerHTML += `
    <div class="t1">
      <img src="${produtos[id].imagem}" alt="${produtos[id].nome}">
      <div class="tendencias_txt">
        <p>${produtos[id].nome}</p>
        <p>${produtos[id].preco}</p>
        <button type="submit" class="button" onclick="window.location.href='produto.html?id=${id}'">
          <span> Compre agora</span>
        </button>
      </div>
    </div>
  `;
}