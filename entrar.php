<?php
require __DIR__ . '/inc/sessao.php';

if ($temSessao) {
    header('Location: minhalista.php');
    exit;
}

$erro = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/bd/ligacao.php';

    $email = trim($_POST['email'] ?? '');
    $palavraPasse = $_POST['password'] ?? '';

    $consulta = $bd->prepare('SELECT id, nome, palavra_passe FROM utilizadores WHERE email = ?');
    $consulta->execute([$email]);
    $utilizador = $consulta->fetch(PDO::FETCH_ASSOC);

    if ($utilizador && password_verify($palavraPasse, $utilizador['palavra_passe'])) {
        iniciarSessao((int) $utilizador['id'], $utilizador['nome']);
    }
    // A mesma mensagem nos dois casos, para não revelar que emails têm conta
    $erro = 'Email ou palavra-passe errados.';
}

$titulo = 'Entrar | CineStream';
require __DIR__ . '/inc/cabecalho.php';
$campo = 'w-full rounded-lg bg-slate-950 border border-gray-700 px-3 py-2 outline-none focus:border-blue-500';
?>

    <main class="flex-1 flex items-center justify-center p-6">
        <div class="w-full max-w-md bg-slate-900 border border-gray-800 rounded-xl shadow-2xl p-8">
            <h1 class="text-2xl font-bold text-center">Entrar</h1>
            <p class="text-sm text-gray-400 text-center mt-2 mb-8">Acede aos teus filmes vistos e comentários</p>

            <form method="post" class="flex flex-col gap-5">
                <div>
                    <label for="email" class="block text-sm mb-1">Email</label>
                    <input type="email" id="email" name="email" required autocomplete="email"
                        value="<?= htmlspecialchars($email) ?>" class="<?= $campo ?>">
                </div>

                <div>
                    <label for="password" class="block text-sm mb-1">Palavra-passe</label>
                    <input type="password" id="password" name="password" required
                        autocomplete="current-password" class="<?= $campo ?>">
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-300">
                    <input type="checkbox" id="mostrar" class="accent-blue-600">
                    Mostrar palavra-passe
                </label>

                <button type="submit" class="rounded-lg bg-blue-700 hover:bg-blue-600 py-2 font-semibold cursor-pointer">Entrar</button>

                <p role="alert" class="text-sm text-center text-red-400"><?= htmlspecialchars($erro) ?></p>
            </form>

            <p class="text-sm text-center text-gray-400">Ainda não tens conta? <a href="registar.php" class="text-blue-400 hover:underline">Criar conta</a></p>
        </div>
    </main>

    <?php require __DIR__ . '/inc/rodape.php'; ?>

    <script src="js/entrar.js"></script>
</body>
</html>
