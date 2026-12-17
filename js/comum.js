// Usado em várias páginas
const apiKey = '053d489831c6eefd525cc9bc4ba2bb19';
const base = 'https://api.themoviedb.org/3';

// Evita que texto vindo de fora seja interpretado como HTML
function escapar(texto) {
    const div = document.createElement('div');
    div.textContent = texto;
    return div.innerHTML.replace(/"/g, '&quot;');
}
