<?php
// Zona de comentários da página do filme.
// Usa as variáveis preparadas no topo do filme.php.
$campo = 'w-full rounded-lg bg-slate-900 border border-gray-700 px-3 py-2 outline-none focus:border-blue-500';
?>
            <!-- Comentários (de todas as contas) -->
            <section id="comentarios" class="mt-12 scroll-mt-6">
                <h2 class="text-xl font-bold mb-1">Comentários</h2>

                <p class="text-sm text-gray-400 mb-6">
                    <?php if ($media !== null): ?>
                        Média dos utilizadores: <?= number_format($media, 1, ',', '') ?>/5
                        (<?= count($comentarios) ?> <?= count($comentarios) === 1 ? 'comentário' : 'comentários' ?>)
                    <?php else: ?>
                        Ainda ninguém comentou este filme.
                    <?php endif; ?>
                </p>

                <?php if ($aviso): ?>
                    <p role="status" class="mb-6 rounded-lg border px-4 py-3 text-sm <?= $aviso['tipo'] === 'ok' ? 'border-green-700 text-green-300' : 'border-red-700 text-red-300' ?>">
                        <?= htmlspecialchars($aviso['texto']) ?>
                    </p>
                <?php endif; ?>

                <?php if ($erroBD): ?>
                    <p class="text-red-300 mb-6"><?= htmlspecialchars($erroBD) ?></p>
                <?php endif; ?>

                <?php if (!$temSessao): ?>
                    <p class="mb-8 rounded-lg bg-slate-900 border border-gray-800 p-4 text-gray-300">
                        <a href="entrar.php" class="text-blue-400 hover:underline">Entra</a> ou
                        <a href="registar.php" class="text-blue-400 hover:underline">cria uma conta</a>
                        para comentar este filme.
                    </p>
                <?php elseif (!$erroBD): ?>
                    <form id="form-comentario" action="comentar.php" method="post"
                        class="mb-10 flex flex-col gap-4 rounded-xl bg-slate-900 border border-gray-800 p-6">
                        <h3 class="font-semibold"><?= $meu ? 'Editar o teu comentário' : 'O teu comentário' ?></h3>

                        <input type="hidden" name="filme_id" value="<?= (int) $filmeId ?>">
                        <!-- Preenchidos pelo JavaScript com os dados do filme (js/filme.js) -->
                        <input type="hidden" name="titulo">
                        <input type="hidden" name="poster_path">
                        <input type="hidden" name="data_estreia">

                        <fieldset>
                            <legend class="text-sm mb-1">Qualificação</legend>
                            <div class="estrelas">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <input type="radio" name="qualificacao" id="q<?= $i ?>" value="<?= $i ?>" required
                                        <?= $meu && (int) $meu['qualificacao'] === $i ? 'checked' : '' ?>>
                                    <label for="q<?= $i ?>" title="<?= $i ?> de 5"><span class="sr-only"><?= $i ?> de 5</span>★</label>
                                <?php endfor; ?>
                            </div>
                        </fieldset>

                        <div>
                            <label for="texto" class="block text-sm mb-1">Descrição</label>
                            <textarea id="texto" name="texto" required maxlength="1000" rows="4"
                                placeholder="O que achaste do filme?" class="<?= $campo ?>"><?= htmlspecialchars($meu['texto'] ?? '') ?></textarea>
                        </div>

                        <div class="flex flex-wrap items-center gap-4">
                            <button type="submit" class="px-6 py-2 rounded-lg bg-blue-700 hover:bg-blue-600 font-semibold cursor-pointer">
                                <?= $meu ? 'Atualizar comentário' : 'Publicar comentário' ?>
                            </button>
                            <p class="text-xs text-gray-400">Ao comentares, o filme aparece nos teus Filmes vistos.</p>
                        </div>
                    </form>
                <?php endif; ?>

                <div class="flex flex-col gap-4">
                    <?php foreach ($comentarios as $c): ?>
                        <?php $meuComentario = $temSessao && (int) $c['utilizador_id'] === (int) $_SESSION['utilizador_id']; ?>
                        <article class="rounded-xl bg-slate-900 border <?= $meuComentario ? 'border-blue-700' : 'border-gray-800' ?> p-5">
                            <header class="flex flex-wrap items-center justify-between gap-2">
                                <p class="font-semibold">
                                    <?= htmlspecialchars($c['nome']) ?>
                                    <?= $meuComentario ? '<span class="text-xs text-blue-400 font-normal">(tu)</span>' : '' ?>
                                </p>
                                <p class="text-sm text-gray-400">
                                    <?= estrelas((int) $c['qualificacao']) ?> · <?= date('d/m/Y', strtotime($c['atualizado_em'])) ?>
                                </p>
                            </header>
                            <p class="mt-3 text-gray-300 whitespace-pre-line break-words"><?= htmlspecialchars($c['texto']) ?></p>

                            <?php if ($meuComentario): ?>
                                <form action="comentar.php" method="post" class="mt-3"
                                    onsubmit="return confirm('Apagar o teu comentário? O filme sai dos teus Filmes vistos.')">
                                    <input type="hidden" name="acao" value="apagar">
                                    <input type="hidden" name="filme_id" value="<?= (int) $filmeId ?>">
                                    <button type="submit" class="text-xs px-3 py-1 rounded border border-red-500 text-red-400 hover:bg-red-950 cursor-pointer">Apagar</button>
                                </form>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
