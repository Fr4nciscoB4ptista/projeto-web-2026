// Minha Lista, guardada na base de dados.
// O cabeçalho (PHP) já traz utilizadorId e filmesGuardados.
function lerLista() {
    return filmesGuardados;
}

function estaNaLista(id) {
    return filmesGuardados.some(f => f.id === id);
}

// Envia o pedido ao PHP e atualiza a cópia que está na página
async function pedirLista(acao, filme) {
    try {
        const resposta = await fetch('api/lista.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ acao, filme })
        });

        if (resposta.status === 401) {
            window.location.href = 'entrar.php';
            return;
        }
        if (!resposta.ok) throw new Error('Resposta inválida: ' + resposta.status);

        filmesGuardados = (await resposta.json()).lista;
    } catch (erro) {
        console.error('Erro ao guardar a lista:', erro);
        alert('Não foi possível atualizar a lista. Tenta novamente.');
    }
}

async function alternarLista(filme) {
    // Sem conta, o botão leva à página de entrar
    if (!utilizadorId) {
        window.location.href = 'entrar.php';
        return;
    }
    await pedirLista(estaNaLista(filme.id) ? 'remover' : 'adicionar', filme);
}

function textoBotao(naLista) {
    return naLista ? '✓ Na lista' : '+ Minha Lista';
}
