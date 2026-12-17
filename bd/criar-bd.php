<?php
// Cria (ou recria) a base de dados bd/cinestream.sqlite.
// No terminal, na pasta do site:  php bd/criar-bd.php
//
// ATENÇÃO: apaga as tabelas. As contas e as listas guardadas perdem-se.

// Só no terminal, para ninguém apagar os dados através do browser
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Corre este ficheiro no terminal.');
}

try {
    require __DIR__ . '/ligacao.php';
    $bd->exec(file_get_contents(__DIR__ . '/esquema.sql'));
    echo 'Base de dados criada.' . PHP_EOL;
} catch (PDOException $erro) {
    echo 'Erro ao criar a base de dados: ' . $erro->getMessage() . PHP_EOL;
    exit(1);
}
