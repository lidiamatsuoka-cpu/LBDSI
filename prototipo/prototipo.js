/* Protótipo visual — apenas alterna estados via ?estado= e preenche
   o formulário de exemplo. Não é código de produção. */

(function () {
  var parametros = new URLSearchParams(window.location.search);
  var estado = parametros.get("estado");

  if (estado) {
    document.body.dataset.estado = estado;
  }

  if (estado === "andamento") {
    var timer = document.querySelector(".timer");

    if (timer) {
      timer.textContent = "00:18";
    }
  }

  if (estado === "tudo") {
    var textoProgresso = document.querySelector(".modo__progresso .progresso__texto");
    var preenchimento = document.querySelector(".modo__progresso .barra__preenchimento");
    var barra = document.querySelector(".modo__progresso .barra");

    if (textoProgresso) {
      textoProgresso.textContent = "4 de 4 concluídas";
    }

    if (preenchimento) {
      preenchimento.style.width = "100%";
    }

    if (barra) {
      barra.setAttribute("aria-valuenow", "4");
    }
  }

  if (estado === "erro") {
    var email = document.getElementById("email");

    if (email) {
      email.value = "ana@exemplo.com";
    }

    var tituloErro = document.getElementById("titulo");
    var passoErroTexto = document.getElementById("passo-1-texto");
    var passoErroDuracao = document.getElementById("passo-1-duracao");

    if (tituloErro) {
      tituloErro.value = "Escovar os dentes";
    }

    if (passoErroTexto) {
      passoErroTexto.value = "Abrir a pasta e pegar a escova";
    }

    if (passoErroDuracao) {
      passoErroDuracao.value = "0";
    }

    var iconeErro = document.getElementById("icone");

    if (iconeErro) {
      iconeErro.setAttribute("aria-invalid", "true");
      iconeErro.setAttribute("aria-describedby", "erro-icone");
    }

    if (passoErroDuracao) {
      passoErroDuracao.setAttribute("aria-invalid", "true");
      passoErroDuracao.setAttribute("aria-describedby", "erro-duracao");
    }
  }

  var remover1 = document.getElementById("remover-1");
  var remover3 = document.getElementById("remover-3");

  if (remover1) {
    remover1.disabled = estado !== "editar";
  }

  if (remover3) {
    remover3.disabled = true;
  }

  if (estado !== "editar") {
    return;
  }

  var titulo = document.getElementById("titulo");
  var icone = document.getElementById("icone");
  var ordem = document.getElementById("ordem");

  if (titulo) {
    titulo.value = "Escovar os dentes";
  }

  if (icone) {
    icone.value = "🦷";
  }

  if (ordem) {
    ordem.value = "2";
  }

  var passo1Texto = document.getElementById("passo-1-texto");
  var passo1Duracao = document.getElementById("passo-1-duracao");
  var passo2Texto = document.getElementById("passo-2-texto");
  var passo2Duracao = document.getElementById("passo-2-duracao");
  var passo3Texto = document.getElementById("passo-3-texto");
  var passo3Duracao = document.getElementById("passo-3-duracao");

  if (passo1Texto) {
    passo1Texto.value = "Abrir a pasta e pegar a escova";
  }

  if (passo1Duracao) {
    passo1Duracao.value = "30";
  }

  if (passo2Texto) {
    passo2Texto.value = "Escovar os dentes";
  }

  if (passo2Duracao) {
    passo2Duracao.value = "120";
  }

  if (passo3Texto) {
    passo3Texto.value = "Guardar a escova";
  }

  if (passo3Duracao) {
    passo3Duracao.value = "20";
  }
})();
