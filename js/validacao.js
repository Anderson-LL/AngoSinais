// Validação do formulário de registo com JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const formRegistro = document.getElementById('form-registro');
    
    if (formRegistro) {
        formRegistro.addEventListener('submit', function(event) {
            let valid = true;
            
            // Obter os campos do formulário
            const nome = document.querySelector('input[name="nome"]');
            const email = document.querySelector('input[name="email"]');
            const senha = document.querySelector('input[name="senha"]');
            const confirmarSenha = document.querySelector('input[name="confirmar_senha"]');
            
            // Limpar mensagens de erro anteriores
            const mensagensErro = document.querySelectorAll('.mensagem.erro');
            mensagensErro.forEach(msg => {
                if (msg.textContent !== '') {
                    msg.textContent = '';
                }
            });
            
            // Validar nome
            if (nome.value.trim() === '') {
                document.querySelector('input[name="nome"] + .mensagem.erro').textContent = 'Por favor, insira um nome.';
                valid = false;
            }
            
            // Validar email
            if (email.value.trim() === '') {
                document.querySelector('input[name="email"] + .mensagem.erro').textContent = 'Por favor, insira um email.';
                valid = false;
            } else {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email.value.trim())) {
                    document.querySelector('input[name="email"] + .mensagem.erro').textContent = 'Por favor, insira um email válido.';
                    valid = false;
                }
            }
            
            // Validar senha
            if (senha.value.trim() === '') {
                document.querySelector('input[name="senha"] + .mensagem.erro').textContent = 'Por favor, insira uma senha.';
                valid = false;
            } else if (senha.value.length < 6) {
                document.querySelector('input[name="senha"] + .mensagem.erro').textContent = 'A senha deve ter pelo menos 6 caracteres.';
                valid = false;
            }
            
            // Validar confirmação de senha
            if (confirmarSenha.value.trim() === '') {
                document.querySelector('input[name="confirmar_senha"] + .mensagem.erro').textContent = 'Por favor, confirme a senha.';
                valid = false;
            } else if (senha.value !== confirmarSenha.value) {
                document.querySelector('input[name="confirmar_senha"] + .mensagem.erro').textContent = 'As senhas não coincidem.';
                valid = false;
            }
            
            if (!valid) {
                event.preventDefault();
            }
        });
    }
});
