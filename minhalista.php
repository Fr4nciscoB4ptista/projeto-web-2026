<?php
require __DIR__ . '/inc/sessao.php';
require __DIR__ . '/inc/estrelas.php';

// Sem sessão não há lista
if (!$temSessao) {
    header('Location: entrar.php');
    exit;
}

// Os filmes vistos são os filmes que este utilizador comentou
$filmes = [];
$erroBD = '';
try {
    require __DIR__ . '/bd/ligacao.php';
    $consulta = $bd->prepare(
        'SELECT filme_id, titulo, poster_path, data_estreia, qualificacao, texto
         FROM comentarios WHERE utilizador_id = ? ORDER BY atualizado_em DESC, rowid DESC'
    );
    $consulta->execute([(int) $_SESSION['utilizador_id']]);
    $filmes = $consulta->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $erro) {
    $erroBD = 'Não foi possível carregar os filmes. Corre "php bd/atualizar-bd.php" no terminal.';
}

$titulo = 'Filmes vistos | CineStream';
$pagina = 'minhalista';
require __DIR__ . '/inc/cabecalho.php';
?>

    <main class="w-full max-w-6xl mx-auto px-6 py-10">

        <h1 class="text-3xl font-bold mb-1">Filmes vistos</h1>
        <p class="text-gray-400 mb-8">
            <?php if ($filmes): ?>
                <?= count($filmes) === 1 ? '1 filme comentado' : count($filmes) . ' filmes comentados' ?>
            <?php else: ?>
                Os filmes que comentares aparecem aqui.
            <?php endif; ?>
        </p>

        <?php if ($erroBD): ?>
            <p class="text-red-300"><?= htmlspecialchars($erroBD) ?></p>
        <?php elseif (!$filmes): ?>
            <div class="text-center py-16">
                <p class="text-xl mb-2">Ainda não comentaste nenhum filme.</p>
                <p class="text-gray-400 mb-6">Escolhe um filme, vê o trailer e deixa o teu comentário.</p>
                <a href="explorar.php" class="inline-block px-6 py-2 rounded bg-blue-700 hover:bg-blue-600 transition-colors">Explorar filmes</a>
            </div>
        <?php else: ?>
            <section aria-label="Filmes vistos" class="grid gap-6 grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
                <?php foreach ($filmes as $f): ?>
                    <article class="flex flex-col">
                        <a href="filme.php?id=<?= (int) $f['filme_id'] ?>" class="block transition-transform hover:scale-105">
                            <?php if ($f['poster_path']): ?>
                                <img src="https://image.tmdb.org/t/p/w500<?= htmlspecialchars($f['poster_path']) ?>"
                                    alt="Cartaz do filme <?= htmlspecialchars($f['titulo']) ?>" loading="lazy"
                                    class="w-full h-auto rounded-lg shadow-md border border-gray-800 aspect-[2/3] object-cover bg-slate-900">
                            <?php else: ?>
                                <div class="w-full aspect-[2/3] rounded-lg border border-gray-800 bg-slate-900 flex items-center justify-center text-gray-500 text-sm">Sem cartaz</div>
                            <?php endif; ?>
                        </a>
                        <h2 class="mt-2 text-sm font-medium truncate" title="<?= htmlspecialchars($f['titulo']) ?>">
                            <a href="filme.php?id=<?= (int) $f['filme_id'] ?>" class="text-gray-200 hover:text-blue-400"><?= htmlspecialchars($f['titulo']) ?></a>
                        </h2>
                        <p class="text-xs text-gray-400">
                            <?= $f['data_estreia'] ? htmlspecialchars(substr($f['data_estreia'], 0, 4)) . ' · ' : '' ?>A tua qualificação: <?= estrelas((int) $f['qualificacao']) ?>
                        </p>
                        <p class="mt-1 text-xs text-gray-500 line-clamp-2"><?= htmlspecialchars($f['texto']) ?></p>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/inc/rodape.php'; ?>

</body>
</html>
