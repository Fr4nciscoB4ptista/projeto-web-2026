<?php
// Os filmes guardados por um utilizador, no formato que o JavaScript usa
function listaDoUtilizador(int $utilizadorId): array
{
    require __DIR__ . '/../bd/ligacao.php';

    $consulta = $bd->prepare(
        'SELECT filme_id AS id, titulo AS title, poster_path, nota AS vote_average, data_estreia AS release_date
         FROM lista WHERE utilizador_id = ? ORDER BY adicionado_em, rowid'
    );
    $consulta->execute([$utilizadorId]);
    return $consulta->fetchAll(PDO::FETCH_ASSOC);
}
