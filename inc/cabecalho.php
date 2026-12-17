<?php
// Cabeçalho comum. Antes do require, cada página pode definir:
//   $titulo      texto do separador
//   $pagina      'explorar', 'surpreende' ou 'minhalista' (destaca o menu)
//   $classesBody classes extra para o <body>
//   $extraHead   HTML extra para o <head>
require_once __DIR__ . '/sessao.php';

$titulo      = $titulo ?? 'CineStream';
$pagina      = $pagina ?? '';
$classesBody = $classesBody ?? '';
$extraHead   = $extraHead ?? '';

$menu = [
    'explorar'   => 'Explorar',
    'surpreende' => 'Surpreende-me',
];
// Os Filmes vistos só aparecem a quem tem sessão
if ($temSessao) {
    $menu['minhalista'] = 'Filmes vistos';
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <?= $extraHead ?>

    <title><?= htmlspecialchars($titulo) ?></title>
</head>
<body class="bg-slate-950 text-white min-h-screen flex flex-col <?= $classesBody ?>">

    <header class="flex flex-wrap items-center justify-between gap-y-3 p-4 sm:p-6 border-b border-gray-800">
        <a href="index.php" class="text-xl sm:text-2xl font-bold">CineStream</a>
        <!-- No telemóvel o menu passa para uma segunda linha -->
        <nav aria-label="Navegação principal" class="order-last w-full sm:order-0 sm:w-auto">
            <ul class="flex justify-around sm:justify-start sm:gap-8 text-sm">
                <?php foreach ($menu as $chave => $rotulo): ?>
                    <li>
                        <a href="<?= $chave ?>.php"
                            <?= $pagina === $chave ? 'aria-current="page"' : '' ?>
                            class="block py-1 <?= $pagina === $chave ? 'text-blue-400 font-semibold' : 'hover:text-gray-400' ?>"><?= $rotulo ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <?php if ($temSessao): ?>
            <form action="sair.php" method="post" class="flex items-center gap-3 text-sm">
                <span class="text-gray-300">Olá, <?= htmlspecialchars($_SESSION['nome']) ?></span>
                <button type="submit" class="px-4 py-2 rounded border border-gray-600 hover:bg-slate-800 cursor-pointer">Sair</button>
            </form>
        <?php else: ?>
            <a href="entrar.php" class="px-4 py-2 text-sm rounded bg-blue-700 hover:bg-blue-600">Entrar</a>
        <?php endif; ?>
    </header>

