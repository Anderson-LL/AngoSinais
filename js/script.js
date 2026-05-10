// Funções gerais do sistema
document.addEventListener('DOMContentLoaded', function() {
    // Efeito de partículas para o fundo
    const particulas = document.querySelector('.particulas');
    if (particulas) {
        // Adicionar efeito de movimento ao passar o mouse
        document.addEventListener('mousemove', function(e) {
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;
            
            particulas.style.background = `
                radial-gradient(circle at ${10 + x * 20}% ${20 + y * 20}%, var(--primaria) 0%, transparent 20%),
                radial-gradient(circle at ${90 - x * 20}% ${80 - y * 20}%, var(--secundaria) 0%, transparent 20%),
                var(--maisEscuro)
            `;
        });
    }
    
    // Validação do formulário de login
    const formLogin = document.getElementById('form-login');
    if (formLogin) {
        formLogin.addEventListener('submit', function(event) {
            let valid = true;
            
            // Obter os campos do formulário
            const email = document.querySelector('input[name="email"]');
            const senha = document.querySelector('input[name="senha"]');
            
            // Limpar mensagens de erro anteriores
            const mensagensErro = document.querySelectorAll('.mensagem.erro');
            mensagensErro.forEach(msg => {
                if (msg.textContent !== '' && !msg.textContent.includes('Email ou senha inválidos')) {
                    msg.textContent = '';
                }
            });
            
            // Validar email
            if (email.value.trim() === '') {
                document.querySelector('input[name="email"] + .mensagem.erro').textContent = 'Por favor, insira o seu email.';
                valid = false;
            }
            
            // Validar senha
            if (senha.value.trim() === '') {
                document.querySelector('input[name="senha"] + .mensagem.erro').textContent = 'Por favor, insira a sua senha.';
                valid = false;
            }
            
            if (!valid) {
                event.preventDefault();
            }
        });
    }
});
