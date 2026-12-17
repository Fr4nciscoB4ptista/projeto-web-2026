// --- CARROSSEL DE tendenciasx ---
const urltendencias = `https://api.themoviedb.org/3/movie/popular?api_key=${apiKey}&language=pt-PT&page=1`;

fetch(urltendencias)
    .then(resposta => resposta.json())
    .then(dados => {
        const contentor = document.getElementById('carrosel-tendencias');
        const filmes = dados.results.slice(0, 10); // Vamos usar 10 filmes

        filmes.forEach(filme => {
            const imagem = `https://image.tmdb.org/t/p/w780${filme.backdrop_path}`;
            
            // Extrair apenas o ano da data de lançamento
            const ano = filme.release_date ? filme.release_date.split('-')[0] : 'N/A';
            
            // Formatar a nota para ter apenas 1 casa decimal (ex: 8.5)
            const nota = filme.vote_average.toFixed(1);

            const cartao = `
                <a href="filme.php?id=${filme.id}" class="swiper-slide relative overflow-hidden rounded-xl shadow-2xl border border-gray-700" style="width: 600px; max-width: 85vw;">
                    <img src="${imagem}" alt="${filme.title}" class="w-full h-auto object-cover block">
                    
                    <!-- Caixa de Informação com Degradê -->
                    <div class="absolute bottom-0 left-0 w-full p-4 md:p-6 bg-gradient-to-t from-black/95 via-black/70 to-transparent flex flex-col justify-end">
                        <h3 class="text-white text-lg md:text-2xl font-bold truncate drop-shadow-md">${filme.title}</h3>
                        
                        <div class="flex items-center gap-3 mt-1 text-xs md:text-sm text-gray-300">
                            <span class="flex items-center gap-1 font-semibold text-yellow-400">
                                ⭐ ${nota}
                            </span>
                            <span>•</span>
                            <span>${ano}</span>
                        </div>
                    </div>
                </a>
            `;
            contentor.innerHTML += cartao;
        });

        // --- INICIALIZAR O EFEITO 3D DO SWIPER ---
        new Swiper('.swiper-tendencias', {
            effect: 'coverflow',
                grabCursor: true,
                centeredSlides: true,
                slidesPerView: 'auto',
                loop: true,
                coverflowEffect: {
                    rotate: 30,       // Ângulo de inclinação (reduzido para ficar mais reto, como no teu desenho)
                    stretch: 250,     // A MAGIA ESTÁ AQUI: Valores positivos puxam os cartões laterais para o centro, sobrepondo-os!
                    depth: 250,       // Empurra os cartões laterais mais para trás (aumenta o efeito 3D)
                    modifier: 1,      // Multiplicador do efeito
                    slideShadows: true, // Mantém o sombreado realista entre eles
            }
        });
    })
    .catch(erro => console.error('Erro ao carregar a API:', erro));

// --- CARROSSÉIS POR CATEGORIA ---
// Para mudar as categorias, edita esta lista (id = número do género na TMDB)
const categorias = [
    { id: 27, nome: 'Terror' },
    { id: 28, nome: 'Ação' }
];

categorias.forEach(categoria => {
    // A secção é criada logo, para as categorias ficarem sempre pela mesma ordem
    const seccao = document.createElement('div');
    seccao.className = 'mb-16 pl-6';
    seccao.innerHTML = `
        <h2 class="text-xl font-bold mb-4">${categoria.nome}</h2>
        <div class="swiper w-full py-4! px-2!">
            <div class="swiper-wrapper"></div>
        </div>
    `;
    document.getElementById('categorias').appendChild(seccao);

    const url = `https://api.themoviedb.org/3/discover/movie?api_key=${apiKey}&language=pt-PT&with_genres=${categoria.id}&page=1`;

    fetch(url)
        .then(resposta => resposta.json())
        .then(dados => {
            const contentor = seccao.querySelector('.swiper-wrapper');

            dados.results.forEach(filme => {
                // Ignorar filmes que não tenham cartaz
                if (!filme.poster_path) return;

                contentor.innerHTML += `
                    <a href="filme.php?id=${filme.id}" class="swiper-slide transition-transform hover:scale-105 cursor-pointer" style="width: 200px;">
                        <img src="https://image.tmdb.org/t/p/w500${filme.poster_path}" alt="${filme.title}" class="w-full h-auto rounded-lg shadow-md border border-gray-800">
                        <h3 class="mt-2 text-sm text-gray-200 font-medium truncate">${filme.title}</h3>
                    </a>
                `;
            });

            new Swiper(seccao.querySelector('.swiper'), {
                slidesPerView: 'auto',
                spaceBetween: 20,
                grabCursor: true,
                freeMode: true,
            });
        })
        .catch(erro => console.error(`Erro ao carregar ${categoria.nome}:`, erro));
});