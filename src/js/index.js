
    const form = document.getElementById("formTarefa");
    const lista = document.getElementById("listaTarefas");

    form.addEventListener("submit", e => {
      e.preventDefault();
      const titulo = document.getElementById("titulo").value;
      if (titulo.trim() !== "") {
        const tarefa = document.createElement("div");
        tarefa.className = "tarefa";
        tarefa.innerHTML = `
          <span>${titulo}</span>
          <button onclick="concluir(this)">✔</button>
        `;
        lista.appendChild(tarefa);
        form.reset();
      }
    });

    function concluir(botao) {
      const span = botao.previousElementSibling;
      span.classList.toggle("concluida");
    }