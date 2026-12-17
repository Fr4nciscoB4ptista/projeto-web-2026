const grelha = document.getElementById('grelha');
const contador = document.getElementById('contador');
const vazio = document.getElementById('vazio');
const btnLimpar = document.getElementById('btn-limpar');

// ---------- Mostrar a lista ----------
function criarCartao(filme) {
    const titulo = escapar(filme.title);
    const ano = filme.release_date ? filme.release_date.split('-')[0] : 'N/A';
    const nota = filme.vote_average ? filme.vote_average.toFixed(1) : '–';

    return `
        <article class="flex flex-col">
            <div class="relative transition-transform hover:scale-105">
                <img src="https://image.tmdb.org/t/p/w500${filme.poster_path}"
                    alt="Cartaz do filme ${titulo}" loading="lazy"
                    class="w-full h-auto rounded-lg shadow-md border border-gray-800 aspect-[2/3] object-cover bg-slate-900">
                <span class="absolute top-2 right-2 bg-black/70 text-yellow-400 text-xs font-semibold px-2 py-1 rounded">⭐ ${nota}</span>
            </div>
            <h2 class="mt-2 text-sm text-gray-200 font-medium truncate" title="${titulo}">${titulo}</h2>
            <p class="text-xs text-gray-400 mb-2">${ano}</p>
            <button type="button" data-id="${filme.id}"
                class="btn-remover mt-auto text-xs py-1 rounded border border-red-500 text-red-400 hover:bg-red-950 transition-colors">
                Remover
            </button>
        </article>
    `;
}

function mostrarLista() {
    // Ignora entradas inválidas (sem id ou sem cartaz)
    const lista = lerLista().filter(f => f && f.id && f.poster_path);

    grelha.innerHTML = lista.map(criarCartao).join('');

    const vazia = lista.length === 0;
    vazio.hidden = !vazia;
    btnLimpar.hidden = vazia;
    contador.textContent = vazia
        ? ''
        : (lista.length === 1 ? '1 filme guardado' : `${lista.length} filmes guardados`);
}

// ---------- Eventos ----------
// Delegação de eventos: um só "click" trata todos os botões "Remover"
grelha.addEventListener('click', async evento => {
    const botao = evento.target.closest('.btn-remover');
    if (!botao) return;

    const id = Number(botao.dataset.id);
    await pedirLista('remover', { id });
    mostrarLista();
});

btnLimpar.addEventListener('click', async () => {
    if (confirm('Queres mesmo remover todos os filmes da lista?')) {
        await pedirLista('limpar');
        mostrarLista();
    }
});

// ---------- Início ----------
mostrarLista();
