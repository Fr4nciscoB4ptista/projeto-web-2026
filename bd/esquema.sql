-- CineStream · Estrutura da base de dados (SQLite)
--
--   utilizadores → quem tem conta
--   comentarios  → o comentário e a qualificação que cada utilizador deu a um filme
--
-- Um utilizador só tem UM comentário por filme (volta a comentar = atualiza).
-- Os "Filmes vistos" de cada utilizador são os filmes que ele comentou.

-- Apagar primeiro as tabelas que dependem das outras
DROP TABLE IF EXISTS comentarios;
DROP TABLE IF EXISTS lista;          -- tabela antiga (Minha Lista)
DROP TABLE IF EXISTS utilizadores;

CREATE TABLE utilizadores (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  nome          TEXT NOT NULL,
  email         TEXT NOT NULL UNIQUE COLLATE NOCASE,  -- usado para entrar
  palavra_passe TEXT NOT NULL,                        -- só o hash (password_hash)
  criado_em     TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE comentarios (
  utilizador_id INTEGER NOT NULL REFERENCES utilizadores(id) ON DELETE CASCADE,
  filme_id      INTEGER NOT NULL,                     -- id do filme na TMDB
  titulo        TEXT    NOT NULL,                     -- guardados para mostrar os Filmes vistos
  poster_path   TEXT    NOT NULL DEFAULT '',          -- sem pedir tudo outra vez à TMDB
  data_estreia  TEXT    NOT NULL DEFAULT '',
  qualificacao  INTEGER NOT NULL CHECK (qualificacao BETWEEN 1 AND 5),
  texto         TEXT    NOT NULL,
  atualizado_em TEXT    NOT NULL DEFAULT (datetime('now')),
  PRIMARY KEY (utilizador_id, filme_id)               -- um comentário por utilizador e filme
);

CREATE INDEX comentarios_filme ON comentarios (filme_id);
