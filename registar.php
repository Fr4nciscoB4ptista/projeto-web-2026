<?php
require __DIR__ . '/inc/sessao.php';

if ($temSessao) {
    header('Location: minhalista.php');
    exit;
}

$erro = '';
$nome = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/bd/ligacao.php';

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $palavraPasse = $_POST['password'] ?? '';

    // O browser já valida, mas o PHP tem de voltar a validar
    if ($nome === '') {
        $erro = 'Escreve o teu nome.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Escreve um email válido.';
    } elseif (strlen($palavraPasse) < 8) {
        $erro = 'A palavra-passe tem de ter pelo menos 8 caracteres.';
    } else {
        $consulta = $bd->prepare('SELECT id FROM utilizadores WHERE email = ?');
        $consulta->execute([$email]);

        if ($consulta->fetch()) {
            $erro = 'Já existe uma conta com esse email.';
        } else {
            $inserir = $bd->prepare('INSERT INTO utilizadores (nome, email, palavra_passe) VALUES (?, ?, ?)');
            $inserir->execute([$nome, $email, password_hash($palavraPasse, PASSWORD_DEFAULT)]);
            iniciarSessao((int) $bd->lastInsertId(), $nome);
        }
    }
}

$titulo = 'Criar conta | CineStream';
require __DIR__ . '/inc/cabecalho.php';
$campo = 'w-full rounded-lg bg-slate-950 border border-gray-700 px-3 py-2 outline-none focus:border-blue-500';
?>

    <main class="flex-1 flex items-center justify-center p-6">
        <div class="w-full max-w-md bg-slate-900 border border-gray-800 rounded-xl shadow-2xl p-8">
            <h1 class="text-2xl font-bold text-center">Criar conta</h1>
            <p class="text-sm text-gray-400 text-center mt-2 mb-8">Comenta filmes e guarda os que já viste</p>

            <form method="post" class="flex flex-col gap-5">
                <div>
                    <label for="nome" class="block text-sm mb-1">Nome</label>
                    <input type="text" id="nome" name="nome" required maxlength="50" autocomplete="name"
                        value="<?= htmlspecialchars($nome) ?>" class="<?= $campo ?>">
                </div>

                <div>
                    <label for="email" class="block text-sm mb-1">Email</label>
                    <input type="email" id="email" name="email" required autocomplete="email"
                        value="<?= htmlspecialchars($email) ?>" class="<?= $campo ?>">
                </div>

                <div>
                    <label for="password" class="block text-sm mb-1">Palavra-passe</label>
                    <input type="password" id="password" name="password" required
                        minlength="8" autocomplete="new-password" class="<?= $campo ?>">
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-300">
                    <input type="checkbox" id="mostrar" class="accent-blue-600">
                    Mostrar palavra-passe
                </label>

                <button type="submit" class="rounded-lg bg-blue-700 hover:bg-blue-600 py-2 font-semibold cursor-pointer">Criar conta</button>

                <p role="alert" class="text-sm text-center text-red-400"><?= htmlspecialchars($erro) ?></p>
            </form>

            <p class="text-sm text-center text-gray-400">Já tens conta? <a href="entrar.php" class="text-blue-400 hover:underline">Entrar</a></p>
        </div>
    </main>

    <?php require __DIR__ . '/inc/rodape.php'; ?>

    <script src="js/entrar.js"></script>
</body>
</html>
