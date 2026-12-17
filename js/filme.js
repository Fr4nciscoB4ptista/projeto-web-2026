// O id do filme vem no endereço, por exemplo: filme.php?id=550
const id = new URLSearchParams(window.location.search).get('id');

const mensagem = document.getElementById('mensagem');

function mostrarErro(texto) {
    mensagem.textContent = texto;
}

// Escolhe o melhor vídeo: primeiro em português, depois em inglês;
// um trailer é preferido a um teaser
function escolherTrailer(videos) {
    const doYoutube = videos.filter(v => v.site === 'YouTube');

    for (const tipo of ['Trailer', 'Teaser']) {
        for (const lingua of ['pt', 'en']) {
            const video = doYoutube.find(v => v.type === tipo && v.iso_639_1 === lingua);
            if (video) return video;
        }
    }
    return doYoutube.find(v => v.type === 'Trailer' || v.type === 'Teaser');
}

function mostrarTrailer(video, titulo) {
    const contentor = document.getElementById('trailer');

    if (!video) {
        contentor.innerHTML = '<p class="text-gray-400">Este filme ainda não tem trailer disponível.</p>';
        return;
    }

    const iframe = document.createElement('iframe');
    iframe.src = `https://www.youtube.com/embed/${video.key}`;
    iframe.title = `Trailer de ${titulo}`;
    iframe.className = 'w-full aspect-video rounded-xl border border-gray-700';
    iframe.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture';
    iframe.allowFullscreen = true;
    iframe.referrerPolicy = 'strict-origin-when-cross-origin';

    // Link de reserva, caso o YouTube não deixe ver o vídeo dentro da página
    const link = document.createElement('a');
    link.href = `https://www.youtube.com/watch?v=${video.key}`;
    link.target = '_blank';
    link.rel = 'noopener';
    link.className = 'inline-block mt-2 text-sm text-gray-400 hover:text-white';
    link.textContent = 'Abrir no YouTube ↗';

    contentor.append(iframe, link);
}

function mostrarElenco(atores) {
    const contentor = document.getElementById('elenco');

    atores.slice(0, 6).forEach(ator => {
        const foto = ator.profile_path
            ? `<img src="https://image.tmdb.org/t/p/w185${ator.profile_path}" alt="${ator.name}" class="w-full aspect-[2/3] object-cover rounded-lg">`
            : '<div class="w-full aspect-[2/3] rounded-lg bg-slate-800 flex items-center justify-center text-3xl">👤</div>';

        contentor.innerHTML += `
            <div>
                ${foto}
                <h3 class="mt-2 text-sm font-medium">${ator.name}</h3>
                <p class="text-xs text-gray-400">${ator.character}</p>
            </div>
        `;
    });
}

function mostrarRecomendados(filmes) {
    const contentor = document.getElementById('recomendados');

    filmes.filter(f => f.poster_path).slice(0, 6).forEach(filme => {
        contentor.innerHTML += `
            <a href="filme.php?id=${filme.id}" class="block transition-transform hover:scale-105">
                <img src="https://image.tmdb.org/t/p/w342${filme.poster_path}" alt="${filme.title}" class="w-full rounded-lg border border-gray-800">
                <h3 class="mt-2 text-sm text-gray-200 truncate">${filme.title}</h3>
            </a>
        `;
    });
}

// Dá ao formulário de comentário os dados do filme (para a lista de Filmes vistos)
function preencherFormulario(filme) {
    const form = document.getElementById('form-comentario');
    if (!form) return; // sem sessão não há formulário

    form.elements.titulo.value = filme.title;
    form.elements.poster_path.value = filme.poster_path || '';
    form.elements.data_estreia.value = filme.release_date || '';
}

function mostrarFilme(filme) {
    preencherFormulario(filme);

    document.title = `${filme.title} | CineStream`;

    if (filme.backdrop_path) {
        document.getElementById('destaque').style.backgroundImage =
            `url(https://image.tmdb.org/t/p/w1280${filme.backdrop_path})`;
    }

    const cartaz = document.getElementById('cartaz');
    if (filme.poster_path) {
        cartaz.src = `https://image.tmdb.org/t/p/w500${filme.poster_path}`;
        cartaz.alt = `Cartaz de ${filme.title}`;
    } else {
        cartaz.remove();
    }

    document.getElementById('titulo').textContent = filme.title;
    document.getElementById('nota').textContent = `⭐ ${filme.vote_average.toFixed(1)}`;
    document.getElementById('ano').textContent = filme.release_date ? filme.release_date.split('-')[0] : 'N/A';
    document.getElementById('duracao').textContent = filme.runtime
        ? `${Math.floor(filme.runtime / 60)}h ${filme.runtime % 60}min`
        : 'N/A';
    document.getElementById('sinopse').textContent = filme.overview || 'Sem sinopse em português.';

    filme.genres.forEach(genero => {
        document.getElementById('generos').innerHTML +=
            `<span class="px-3 py-1 text-xs rounded-full border border-gray-600">${genero.name}</span>`;
    });

    mostrarTrailer(escolherTrailer(filme.videos.results), filme.title);
    mostrarElenco(filme.credits.cast);
    mostrarRecomendados(filme.recommendations.results);

    mensagem.classList.add('hidden');
    document.getElementById('conteudo').classList.remove('hidden');
}

if (!id) {
    mostrarErro('Nenhum filme escolhido. Volta à página principal e clica num filme.');
} else {
    // append_to_response traz tudo num só pedido.
    // include_video_language: muitos filmes só têm trailer em inglês.
    const url = `https://api.themoviedb.org/3/movie/${encodeURIComponent(id)}?api_key=${apiKey}&language=pt-PT&append_to_response=videos,credits,recommendations&include_video_language=pt,en,null`;

    fetch(url)
        .then(resposta => {
            if (!resposta.ok) throw new Error(`Erro ${resposta.status}`);
            return resposta.json();
        })
        .then(mostrarFilme)
        .catch(erro => {
            console.error('Erro ao carregar o filme:', erro);
            mostrarErro('Não foi possível carregar o filme.');
        });
}
