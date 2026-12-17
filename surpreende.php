<?php
$titulo = 'Surpreende-me | CineStream';
$pagina = 'surpreende';
require __DIR__ . '/inc/cabecalho.php';
?>

    <main class="w-full max-w-5xl mx-auto px-6 py-10">

        <h1 class="text-3xl font-bold mb-2 text-center">Surpreende-me</h1>
        <p class="text-gray-400 mb-8 text-center">Não sabes o que ver? Deixa-nos escolher por ti.</p>

        <!-- Filtros (opcionais) -->
        <form id="filtros" class="flex flex-col sm:flex-row gap-4 justify-center mb-6" onsubmit="return false">
            <div class="sm:w-56">
                <label for="genero" class="block text-sm text-gray-300 mb-1">Género</label>
                <select id="genero" name="genero"
                    class="w-full p-2 rounded bg-slate-900 border border-gray-700 focus:border-blue-500 focus:outline-none">
                    <option value="">Qualquer</option>
                </select>
            </div>
            <div class="sm:w-56">
                <label for="nota" class="block text-sm text-gray-300 mb-1">Nota mínima</label>
                <select id="nota" name="nota"
                    class="w-full p-2 rounded bg-slate-900 border border-gray-700 focus:border-blue-500 focus:outline-none">
                    <option value="">Qualquer</option>
                    <option value="6">6 ou mais</option>
                    <option value="7">7 ou mais</option>
                    <option value="8">8 ou mais</option>
                </select>
            </div>
        </form>

        <div class="text-center mb-10">
            <button id="btn-surpreender" type="button"
                class="px-8 py-3 rounded-lg bg-blue-700 hover:bg-blue-600 transition-colors text-lg font-semibold disabled:opacity-50 disabled:cursor-not-allowed">
                🎲 Surpreende-me!
            </button>
        </div>

        <!-- Estado (a carregar / erros) -->
        <p id="estado" class="text-center text-gray-400 mb-6" aria-live="polite"></p>

        <!-- Resultado (preenchido pelo JavaScript) -->
        <section id="resultado" aria-label="Filme sugerido"></section>
    </main>

    <?php require __DIR__ . '/inc/rodape.php'; ?>

    <script src="js/comum.js"></script>
    <script src="js/surpreende.js"></script>

</body>
</html>
