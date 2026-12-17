<?php
$titulo = 'CineStream';
$extraHead = '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">';
require __DIR__ . '/inc/cabecalho.php';
?>

    <!------- Conteúdo Principal ------->
   <main class="w-full py-10 overflow-hidden">
        <h1 class="sr-only">CineStream</h1>
    
        <!-- Secção Tendências -->
        <div class="mb-16">
            <h2 class="text-center text-xl italic mb-6">Tendencias</h2>
            
            <!-- Estrutura do Swiper -->
            <div class="swiper swiper-tendencias w-full pt-12 pb-12">
                <div class="swiper-wrapper" id="carrosel-tendencias">
                    <!-- O JavaScript vai injetar os filmes aqui -->
                </div>
            </div>
        </div>

        <!-- Categorias (Ação e seguintes são criadas pelo JavaScript) -->
        <div id="categorias"></div>

    </main>

    <?php require __DIR__ . '/inc/rodape.php'; ?>





    <!------- Carroçel de filmes ------->

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!------- API ------->
    <script src="js/comum.js"></script>
    <script src="js/index.js"></script>
</body>
</html>
