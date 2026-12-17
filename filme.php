<?php
require __DIR__ . '/inc/sessao.php';
require __DIR__ . '/inc/estrelas.php';

// O id vem no endereço: filme.php?id=550
$filmeId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;

$comentarios = [];   // comentários de TODAS as contas
$meu = null;         // o comentário de quem tem sessão (se existir)
$media = null;
$erroBD = '';

if ($filmeId) {
    try {
        require __DIR__ . '/bd/ligacao.php';

        $consulta = $bd->prepare(
            'SELECT c.utilizador_id, c.qualificacao, c.texto, c.atualizado_em, u.nome
             FROM comentarios c JOIN utilizadores u ON u.id = c.utilizador_id
             WHERE c.filme_id = ?
             ORDER BY c.atualizado_em DESC, c.rowid DESC'
        );
        $consulta->execute([$filmeId]);
        $comentarios = $consulta->fetchAll(PDO::FETCH_ASSOC);

        foreach ($comentarios as $c) {
            if ($temSessao && (int) $c['utilizador_id'] === (int) $_SESSION['utilizador_id']) {
                $meu = $c;
            }
        }
        if ($comentarios) {
            $media = array_sum(array_column($comentarios, 'qualificacao')) / count($comentarios);
        }
    } catch (PDOException $erro) {
        $erroBD = 'Não foi possível carregar os comentários. Corre "php bd/atualizar-bd.php" no terminal.';
    }
}

// Mensagem deixada pelo comentar.php (aparece uma só vez)
$aviso = $_SESSION['aviso'] ?? null;
unset($_SESSION['aviso']);

// Estrelas escolhidas na qualificação (CSS simples, funciona sem JavaScript)
$extraHead = '<style>
    .estrelas { position: relative; display: inline-flex; flex-direction: row-reverse; gap: .25rem; font-size: 2rem; line-height: 1; }
    .estrelas input { position: absolute; opacity: 0; width: 1px; height: 1px; }
    .estrelas label { cursor: pointer; color: #475569; }
    .estrelas input:checked ~ label, .estrelas label:hover, .estrelas label:hover ~ label { color: #facc15; }
    .estrelas input:focus-visible + label { outline: 2px solid #3b82f6; border-radius: 4px; }
</style>';

$titulo = 'Filme | CineStream';
require __DIR__ . '/inc/cabecalho.php';
?>

    <!-- Mensagem de carregamento ou de erro -->
    <p id="mensagem" class="text-center text-gray-400 py-20">A carregar o filme...</p>

    <!------- Conteúdo Principal (fica escondido até os dados chegarem) ------->
    <main id="conteudo" class="w-full hidden pb-16">

        <!-- Destaque: imagem de fundo + cartaz + informação -->
        <section id="destaque" class="bg-cover bg-center">
            <div class="bg-linear-to-t from-slate-950 via-slate-950/80 to-slate-950/50">
                <div class="max-w-6xl mx-auto p-6 md:py-16 flex flex-col md:flex-row gap-8 items-center md:items-end">
                    <img id="cartaz" src="" alt="" class="w-56 md:w-72 rounded-xl shadow-2xl border border-gray-700">

                    <div>
                        <h2 id="titulo" class="text-3xl md:text-5xl font-bold"></h2>

                        <div class="flex flex-wrap items-center gap-3 mt-3 text-sm text-gray-300">
                            <span id="nota" class="font-semibold text-yellow-400"></span>
                            <span>•</span>
                            <span id="ano"></span>
                            <span>•</span>
                            <span id="duracao"></span>
                        </div>

                        <div id="generos" class="flex flex-wrap gap-2 mt-4"></div>

                        <p id="sinopse" class="mt-4 max-w-2xl text-gray-300 leading-relaxed"></p>

                        <a href="#seccao-trailer" class="inline-block mt-6 px-6 py-3 rounded-lg bg-blue-700 hover:bg-blue-600 font-semibold">▶ Ver trailer</a>
                        <a href="#comentarios" class="inline-block mt-6 ml-2 px-6 py-3 rounded-lg border border-blue-500 hover:bg-blue-900 font-semibold">💬 Comentar</a>
                    </div>
                </div>
            </div>
        </section>

        <div class="max-w-6xl mx-auto px-6">

            <!-- Trailer do YouTube -->
            <section id="seccao-trailer" class="mt-10 scroll-mt-6">
                <h2 class="text-xl font-bold mb-4">Trailer</h2>
                <div id="trailer"></div>
            </section>

<?php if ($filmeId): require __DIR__ . '/inc/comentarios.php'; endif; ?>

            <!-- Elenco -->
            <section class="mt-12">
                <h2 class="text-xl font-bold mb-4">Elenco principal</h2>
                <div id="elenco" class="grid grid-cols-3 md:grid-cols-6 gap-4"></div>
            </section>

            <!-- Recomendados -->
            <section class="mt-12">
                <h2 class="text-xl font-bold mb-4">Também podes gostar</h2>
                <div id="recomendados" class="grid grid-cols-3 md:grid-cols-6 gap-4"></div>
            </section>

        </div>
    </main>

    <?php require __DIR__ . '/inc/rodape.php'; ?>


    <!------- API ------->
    <script src="js/comum.js"></script>
    <script src="js/filme.js"></script>
</body>
</html>
