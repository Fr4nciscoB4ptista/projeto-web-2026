<?php
// Atualiza a base de dados que já tens, SEM apagar as contas:
//   - cria a tabela comentarios
//   - apaga a tabela lista (a antiga Minha Lista)
// No terminal, na pasta do site:  php bd/atualizar-bd.php
//
// (O criar-bd.php faz o mesmo, mas começa tudo do zero.)

// Só no terminal, tal como o criar-bd.php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Corre este ficheiro no terminal.');
}

try {
    require __DIR__ . '/ligacao.php';

    $existe = $bd->query("SELECT COUNT(*) FROM sqlite_master WHERE type = 'table' AND name = 'utilizadores'")->fetchColumn();
    if (!$existe) {
        // O SQLite acabou de criar um ficheiro vazio: não serve de nada
        unset($bd);
        unlink(__DIR__ . '/cinestream.sqlite');
        exit('Ainda não existe base de dados. Corre primeiro: php bd/criar-bd.php' . PHP_EOL);
    }

    // Igual à tabela do esquema.sql
    $bd->exec("
        CREATE TABLE IF NOT EXISTS comentarios (
          utilizador_id INTEGER NOT NULL REFERENCES utilizadores(id) ON DELETE CASCADE,
          filme_id      INTEGER NOT NULL,
          titulo        TEXT    NOT NULL,
          poster_path   TEXT    NOT NULL DEFAULT '',
          data_estreia  TEXT    NOT NULL DEFAULT '',
          qualificacao  INTEGER NOT NULL CHECK (qualificacao BETWEEN 1 AND 5),
          texto         TEXT    NOT NULL,
          atualizado_em TEXT    NOT NULL DEFAULT (datetime('now')),
          PRIMARY KEY (utilizador_id, filme_id)
        );
        CREATE INDEX IF NOT EXISTS comentarios_filme ON comentarios (filme_id);
        DROP TABLE IF EXISTS lista;
    ");

    $contas = $bd->query('SELECT COUNT(*) FROM utilizadores')->fetchColumn();
    echo "Base de dados atualizada. As $contas contas mantêm-se." . PHP_EOL;
} catch (PDOException $erro) {
    echo 'Erro ao atualizar a base de dados: ' . $erro->getMessage() . PHP_EOL;
    exit(1);
}
