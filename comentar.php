<?php
// Recebe o formulário de comentário da página do filme (guardar ou apagar)
require __DIR__ . '/inc/sessao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
if (!$temSessao) {
    header('Location: entrar.php');
    exit;
}

$filmeId = filter_var($_POST['filme_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$filmeId) {
    header('Location: index.php');
    exit;
}

// Contar e cortar texto com acentos sem precisar da extensão mbstring
// (o PHP do Windows nem sempre a traz ativa)
function comprimento(string $texto): int
{
    return (int) preg_match_all('/./su', $texto);
}

function cortar(string $texto, int $max): string
{
    return preg_match('/^.{0,' . $max . '}/su', $texto, $m) ? $m[0] : '';
}

function voltar(int $filmeId, string $tipo, string $texto): void
{
    $_SESSION['aviso'] = ['tipo' => $tipo, 'texto' => $texto];
    header('Location: filme.php?id=' . $filmeId . '#comentarios');
    exit;
}

require __DIR__ . '/bd/ligacao.php';

// O utilizador vem SEMPRE da sessão, nunca do formulário
$utilizadorId = (int) $_SESSION['utilizador_id'];

// A conta pode já não existir (por exemplo, se a base de dados foi recriada)
$consulta = $bd->prepare('SELECT 1 FROM utilizadores WHERE id = ?');
$consulta->execute([$utilizadorId]);
if (!$consulta->fetchColumn()) {
    $_SESSION = [];
    session_destroy();
    header('Location: entrar.php');
    exit;
}

if (($_POST['acao'] ?? '') === 'apagar') {
    $bd->prepare('DELETE FROM comentarios WHERE utilizador_id = ? AND filme_id = ?')->execute([$utilizadorId, $filmeId]);
    voltar($filmeId, 'ok', 'Comentário apagado. O filme saiu dos teus Filmes vistos.');
}

// ---------- Guardar ----------
// O browser já valida, mas o PHP tem de voltar a validar
$qualificacao = filter_var($_POST['qualificacao'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
$texto = trim($_POST['texto'] ?? '');
$tituloFilme = cortar(trim($_POST['titulo'] ?? ''), 200);

if (!$qualificacao) {
    voltar($filmeId, 'erro', 'Escolhe uma qualificação de 1 a 5 estrelas.');
}
if ($texto === '' || !preg_match('//u', $texto) || comprimento($texto) > 1000) {
    voltar($filmeId, 'erro', 'Escreve um comentário com até 1000 caracteres.');
}
if ($tituloFilme === '') {
    voltar($filmeId, 'erro', 'Não foi possível identificar o filme. Recarrega a página.');
}

// O cartaz e a data só são aceites no formato certo
$cartaz = $_POST['poster_path'] ?? '';
if (!is_string($cartaz) || !preg_match('#^/[\w.-]+$#', $cartaz)) {
    $cartaz = '';
}
$estreia = $_POST['data_estreia'] ?? '';
if (!is_string($estreia) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $estreia)) {
    $estreia = '';
}

// Se já comentaste este filme, atualiza o comentário
$guardar = $bd->prepare(
    "INSERT INTO comentarios (utilizador_id, filme_id, titulo, poster_path, data_estreia, qualificacao, texto)
     VALUES (?, ?, ?, ?, ?, ?, ?)
     ON CONFLICT (utilizador_id, filme_id) DO UPDATE SET
        titulo = excluded.titulo, poster_path = excluded.poster_path, data_estreia = excluded.data_estreia,
        qualificacao = excluded.qualificacao, texto = excluded.texto, atualizado_em = datetime('now')"
);
$guardar->execute([$utilizadorId, $filmeId, $tituloFilme, $cartaz, $estreia, $qualificacao, $texto]);

voltar($filmeId, 'ok', 'Comentário guardado. O filme está nos teus Filmes vistos.');