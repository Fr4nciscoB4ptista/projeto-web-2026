const campoPesquisa = document.getElementById('pesquisa');
const selectGenero = document.getElementById('genero');
const selectOrdem = document.getElementById('ordem');
const opcaoRelevancia = document.getElementById('opcao-relevancia');
const grelha = document.getElementById('grelha');
const estado = document.getElementById('estado');
const btnMais = document.getElementById('btn-mais');

let pagina = 1;
let totalPaginas = 1;
let temporizador;
let pedidoAtual = 0;        // identifica o último pedido, para ignorar respostas antigas
let filmesPesquisa = [];    // resultados acumulados da pesquisa (género e ordem aplicam-se aqui)
let estavaAPesquisar = false;

// ---------- Cartões ----------
function criarCartao(filme) {
    const ano = filme.release_date ? filme.release_date.split('-')[0] : 'N/A';
    const nota = filme.vote_average ? filme.vote_average.toFixed(1) : '–';
    const titulo = escapar(filme.title);

    return `
        <article class="flex flex-col">
            <a href="filme.php?id=${filme.id}" class="block transition-transform hover:scale-105">
                <img src="https://image.tmdb.org/t/p/w500${filme.poster_path}"
                    alt="Cartaz do filme ${titulo}"
                    loading="lazy"
                    class="w-full h-auto rounded-lg shadow-md border border-gray-800 aspect-[2/3] object-cover bg-slate-900">
            </a>
            <h2 class="mt-2 text-sm font-medium truncate" title="${titulo}">
                <a href="filme.php?id=${filme.id}" class="text-gray-200 hover:text-blue-400">${titulo}</a>
            </h2>
            <p class="text-xs text-gray-400 mb-2">
                <span class="text-yellow-400 font-semibold">⭐ ${nota}</span> • ${ano}
            </p>
        </article>
    `;
}

// ---------- Pedidos à API ----------
function aPesquisar() {
    return campoPesquisa.value.trim() !== '';
}

function montarUrl() {
    // Com pesquisa usamos /search/movie. Essa rota não aceita género nem ordem,
    // por isso estes dois filtros são aplicados depois, no cliente.
    if (aPesquisar()) {
        return `${base}/search/movie?api_key=${apiKey}&language=pt-PT&query=${encodeURIComponent(campoPesquisa.value.trim())}&page=${pagina}`;
    }

    const genero = selectGenero.value;
    const ordem = selectOrdem.value;
    const hoje = new Date().toISOString().split('T')[0];

    let url = `${base}/discover/movie?api_key=${apiKey}&language=pt-PT&sort_by=${ordem}&page=${pagina}`;
    if (genero) url += `&with_genres=${genero}`;

    // Evitar filmes ainda não estreados nas ordenações por data
    if (ordem.startsWith('primary_release_date')) {
        url += `&primary_release_date.lte=${hoje}`;
    }
    // Evitar filmes com 1 ou 2 votos no topo dos "melhor avaliados"
    if (ordem === 'vote_average.desc') {
        url += '&vote_count.gte=300';
    }
    return url;
}

// Ordenação feita no cliente (só para resultados de pesquisa)
function ordenarPesquisa(filmes, ordem) {
    const lista = [...filmes];
    const data = f => f.release_date || '';

    switch (ordem) {
        case 'popularity.desc':
            return lista.sort((a, b) => b.popularity - a.popularity);
        case 'vote_average.desc':
            return lista.sort((a, b) => b.vote_average - a.vote_average);
        case 'primary_release_date.desc':
            return lista.sort((a, b) => data(b).localeCompare(data(a)));
        case 'primary_release_date.asc':
            // Filmes sem data ficam no fim
            return lista.sort((a, b) => (data(a) || '9999').localeCompare(data(b) || '9999'));
        case 'title.asc':
            return lista.sort((a, b) => a.title.localeCompare(b.title, 'pt'));
        default:
            return lista; // "relevancia": mantém a ordem do TMDB
    }
}

// Mostra os resultados da pesquisa aplicando género e ordem
function mostrarPesquisa() {
    const generoEscolhido = Number(selectGenero.value);

    let filmes = filmesPesquisa;
    if (generoEscolhido) {
        filmes = filmes.filter(f => f.genre_ids.includes(generoEscolhido));
    }
    filmes = ordenarPesquisa(filmes, selectOrdem.value);

    grelha.innerHTML = filmes.map(criarCartao).join('');

    if (filmes.length > 0) {
        estado.textContent = `Resultados para "${campoPesquisa.value.trim()}"`;
    } else if (pagina < totalPaginas) {
        estado.textContent = 'Nenhum filme com estes filtros nos resultados já carregados. Experimenta "Carregar mais".';
    } else {
        estado.textContent = 'Não foram encontrados filmes.';
    }

    btnMais.hidden = pagina >= totalPaginas;
}

function carregarFilmes(limpar) {
    if (limpar) {
        pagina = 1;
        grelha.innerHTML = '';
        filmesPesquisa = [];
    }

    const numeroPedido = ++pedidoAtual;
    estado.textContent = 'A carregar...';
    btnMais.hidden = true;

    fetch(montarUrl())
        .then(resposta => {
            if (!resposta.ok) throw new Error('Resposta inválida: ' + resposta.status);
            return resposta.json();
        })
        .then(dados => {
            // Se entretanto foi feito outro pedido, esta resposta já não interessa
            if (numeroPedido !== pedidoAtual) return;

            totalPaginas = dados.total_pages;
            const filmes = dados.results.filter(f => f.poster_path);

            if (aPesquisar()) {
                filmesPesquisa.push(...filmes);
                mostrarPesquisa();
                return;
            }

            // Montar tudo de uma vez (em vez de innerHTML += dentro do ciclo)
            grelha.insertAdjacentHTML('beforeend', filmes.map(criarCartao).join(''));

            if (grelha.children.length === 0) {
                estado.textContent = 'Não foram encontrados filmes.';
            } else {
                estado.textContent = '';
            }

            btnMais.hidden = pagina >= totalPaginas;
        })
        .catch(erro => {
            if (numeroPedido !== pedidoAtual) return;
            console.error('Erro ao carregar filmes:', erro);
            estado.textContent = 'Ocorreu um erro ao carregar os filmes. Tenta novamente.';
        });
}

// "Relevância" só faz sentido com pesquisa: ativa-se ao pesquisar e desativa-se ao limpar
function sincronizarOrdem() {
    const pesquisando = aPesquisar();
    opcaoRelevancia.disabled = !pesquisando;

    if (pesquisando && !estavaAPesquisar) {
        selectOrdem.value = 'relevancia';
    } else if (!pesquisando && selectOrdem.value === 'relevancia') {
        selectOrdem.value = 'popularity.desc';
    }
    estavaAPesquisar = pesquisando;
}

// Género e ordem: com pesquisa só reorganizam o que já está carregado
function aoMudarFiltros() {
    if (aPesquisar()) {
        mostrarPesquisa();
    } else {
        carregarFilmes(true);
    }
}

function carregarGeneros() {
    fetch(`${base}/genre/movie/list?api_key=${apiKey}&language=pt-PT`)
        .then(resposta => resposta.json())
        .then(dados => {
            selectGenero.insertAdjacentHTML('beforeend',
                dados.genres.map(g => `<option value="${g.id}">${escapar(g.name)}</option>`).join(''));
        })
        .catch(erro => console.error('Erro ao carregar géneros:', erro));
}

// ---------- Eventos ----------
// Pesquisa com pequeno atraso para não fazer um pedido por cada letra
campoPesquisa.addEventListener('input', () => {
    clearTimeout(temporizador);
    temporizador = setTimeout(() => {
        sincronizarOrdem();
        carregarFilmes(true);
    }, 400);
});

selectGenero.addEventListener('change', aoMudarFiltros);
selectOrdem.addEventListener('change', aoMudarFiltros);

btnMais.addEventListener('click', () => {
    pagina++;
    carregarFilmes(false);
});

// ---------- Início ----------
carregarGeneros();
carregarFilmes(true);
