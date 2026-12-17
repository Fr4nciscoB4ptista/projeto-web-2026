const password = document.getElementById('password');

document.getElementById('mostrar').addEventListener('change', evento => {
    password.type = evento.target.checked ? 'text' : 'password';
});

