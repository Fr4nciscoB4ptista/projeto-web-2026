<?php
$titulo = 'Explorar | CineStream';
$pagina = 'explorar';
require __DIR__ . '/inc/cabecalho.php';
?>

    <!------- Conteúdo Principal ------->
    <main class="w-full max-w-6xl mx-auto px-6 py-10">

        <h1 class="text-3xl font-bold mb-2">Explorar</h1>
        <p class="text-gray-400 mb-8">Pesquisa um filme, filtra por género e escolhe como ordenar.</p>

        <!-- Filtros -->
        <form id="filtros" role="search" class="flex flex-col sm:flex-row gap-4 mb-10" onsubmit="return false">
            <div class="flex-1">
                <label for="pesquisa" class="block text-sm text-gray-300 mb-1">Pesquisar</label>
                <input type="search" id="pesquisa" name="pesquisa" placeholder="Ex.: Interstellar"
                    autocomplete="off"
                    class="w-full p-2 rounded bg-slate-900 border border-gray-700 focus:border-blue-500 focus:outline-none">
            </div>
            <div class="sm:w-60">
                <label for="genero" class="block text-sm text-gray-300 mb-1">Género</label>
                <select id="genero" name="genero"
                    class="w-full p-2 rounded bg-slate-900 border border-gray-700 focus:border-blue-500 focus:outline-none">
                    <option value="">Todos</option>
                </select>
            </div>
            <div class="sm:w-60">
                <label for="ordem" class="block text-sm text-gray-300 mb-1">Ordenar por</label>
                <select id="ordem" name="ordem"
                    class="w-full p-2 rounded bg-slate-900 border border-gray-700 focus:border-blue-500 focus:outline-none">
                    <!-- Só fica disponível quando há uma pesquisa ativa -->
                    <option value="relevancia" id="opcao-relevancia" disabled>Relevância (pesquisa)</option>
                    <option value="popularity.desc">Mais populares</option>
                    <option value="vote_average.desc">Melhor avaliados</option>
                    <option value="primary_release_date.desc">Mais recentes</option>
                    <option value="primary_release_date.asc">Mais antigos</option>
                    <option value="title.asc">Título (A-Z)</option>
                </select>
            </div>
        </form>

        <!-- Estado (resultados / erros) -->
        <p id="estado" class="text-gray-400 mb-4" aria-live="polite"></p>

        <!-- Grelha de cartazes: 2 colunas no telemóvel, 3 no tablet, 4 e 5 em ecrãs maiores -->
        <section id="grelha" aria-label="Resultados"
            class="grid gap-6 grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
        </section>

        <!-- Carregar mais -->
        <div class="text-center mt-10">
            <button id="btn-mais" type="button" hidden
                class="px-6 py-2 rounded bg-blue-700 hover:bg-blue-600 transition-colors">
                Carregar mais
            </button>
        </div>
    </main>

    <?php require __DIR__ . '/inc/rodape.php'; ?>

    <script src="js/comum.js"></script>
    <script src="js/explorar.js"></script>
</body>
</html>
