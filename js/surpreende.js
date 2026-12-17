const imgBase = 'https://image.tmdb.org/t/p';

const selectGenero = document.getElementById('genero');
const selectNota = document.getElementById('nota');
const btnSurpreender = document.getElementById('btn-surpreender');
const estado = document.getElementById('estado');
const resultado = document.getElementById('resultado');

let ultimoId = null; // para não repetir o mesmo filme duas vezes seguidas

// ---------- Utilitários ----------
function pedir(url) {
    return fetch(url).then(resposta => {
        if (!resposta.ok) throw new Error('Resposta inválida: ' + resposta.status);
        return resposta.json();
    });
}

function formatarDuracao(minutos) {
    if (!minutos) return null;
    const h = Math.floor(minutos / 60);
    const m = minutos % 60;
    return h > 0 ? `${h}h ${m}min` : `${m}min`;
}

// ---------- Escolher um filme ao acaso ----------
function montarUrl(pagina) {
    let url = `${base}/discover/movie?api_key=${apiKey}&language=pt-PT&sort_by=popularity.desc&vote_count.gte=300&page=${pagina}`;
    if (selectGenero.value) url += `&with_genres=${selectGenero.value}`;
    if (selectNota.value) url += `&vote_average.gte=${selectNota.value}`;
    return url;
}

function aceitaveis(filmes) {
    return filmes.filter(f => f.poster_path && f.id !== ultimoId);
}

async function escolherFilme() {
    // Página aleatória entre 1 e 20 (cada página tem 20 filmes)
    const pagina = Math.floor(Math.random() * 20) + 1;
    let dados = await pedir(montarUrl(pagina));
    let filmes = aceitaveis(dados.results);

    // Se os filtros deixarem poucos filmes, essa página pode vir vazia: voltamos à primeira
    if (filmes.length === 0 && pagina !== 1) {
        dados = await pedir(montarUrl(1));
        filmes = aceitaveis(dados.results);
    }

    if (filmes.length === 0) return null;
    return filmes[Math.floor(Math.random() * filmes.length)];
}

// ---------- Mostrar o filme ----------
function mostrarFilme(filme) {
    const titulo = escapar(filme.title);
    const ano = filme.release_date ? filme.release_date.split('-')[0] : 'N/A';
    const nota = filme.vote_average ? filme.vote_average.toFixed(1) : '–';
    const duracao = formatarDuracao(filme.runtime);
    const sinopse = filme.overview
        ? escapar(filme.overview)
        : 'Sem sinopse disponível em português.';

    const generos = filme.genres.map(g =>
        `<span class="text-xs px-2 py-1 rounded-full border border-gray-600 text-gray-300">${escapar(g.name)}</span>`
    ).join('');

    // Primeiro trailer do YouTube, se existir
    const trailer = filme.videos.results.find(v => v.site === 'YouTube' && v.type === 'Trailer');
    const linkTrailer = trailer
        ? `<a href="https://www.youtube.com/watch?v=${trailer.key}" target="_blank" rel="noopener"
                class="px-4 py-2 rounded border border-gray-600 hover:bg-slate-800 transition-colors text-sm">▶ Ver trailer ↗</a>`
        : '';

    resultado.innerHTML = `
        <article class="flex flex-col md:flex-row gap-8 bg-slate-900 border border-gray-800 rounded-xl p-6">
            <img src="${imgBase}/w500${filme.poster_path}" alt="Cartaz do filme ${titulo}"
                class="w-48 md:w-64 mx-auto md:mx-0 self-start rounded-lg shadow-lg border border-gray-700">

            <div class="flex-1">
                <h2 class="text-2xl md:text-3xl font-bold">${titulo}</h2>
                ${filme.tagline ? `<p class="italic text-gray-400 mt-1">${escapar(filme.tagline)}</p>` : ''}

                <p class="flex flex-wrap items-center gap-3 mt-3 text-sm text-gray-300">
                    <span class="font-semibold text-yellow-400">⭐ ${nota}</span>
                    <span>•</span>
                    <span>${ano}</span>
                    ${duracao ? `<span>•</span><span>${duracao}</span>` : ''}
                </p>

                <div class="flex flex-wrap gap-2 mt-4">${generos}</div>

                <h3 class="mt-6 mb-1 font-semibold">Sinopse</h3>
                <p class="text-gray-300 leading-relaxed">${sinopse}</p>

                <div class="flex flex-wrap gap-3 mt-6">
                    <a href="filme.php?id=${filme.id}"
                        class="px-4 py-2 rounded bg-blue-700 hover:bg-blue-600 transition-colors text-sm">Ver página do filme</a>
                    ${linkTrailer}
                </div>
            </div>
        </article>
    `;
}

// ---------- Botão principal ----------
async function surpreender() {
    btnSurpreender.disabled = true;
    estado.textContent = 'A escolher um filme para ti...';

    try {
        const escolhido = await escolherFilme();

        if (!escolhido) {
            resultado.innerHTML = '';
            estado.textContent = 'Nenhum filme encontrado com estes filtros. Tenta outra combinação.';
            return;
        }

        // Detalhes completos (duração, géneros, sinopse, trailer)
        const detalhes = await pedir(
            `${base}/movie/${escolhido.id}?api_key=${apiKey}&language=pt-PT&append_to_response=videos&include_video_language=pt,en`
        );

        ultimoId = detalhes.id;
        mostrarFilme(detalhes);
        estado.textContent = '';
        btnSurpreender.textContent = '🎲 Outro filme!';
    } catch (erro) {
        console.error('Erro ao escolher filme:', erro);
        estado.textContent = 'Ocorreu um erro ao carregar o filme. Tenta novamente.';
    } finally {
        btnSurpreender.disabled = false;
    }
}

// ---------- Eventos ----------
btnSurpreender.addEventListener('click', surpreender);

// ---------- Início ----------
pedir(`${base}/genre/movie/list?api_key=${apiKey}&language=pt-PT`)
    .then(dados => {
        selectGenero.insertAdjacentHTML('beforeend',
            dados.genres.map(g => `<option value="${g.id}">${escapar(g.name)}</option>`).join(''));
    })
    .catch(erro => console.error('Erro ao carregar géneros:', erro));
