<?php
// Incluir o cabeçalho
include_once 'includes/header.php';

// Definir variáveis e inicializar com valores vazios
$nome = $email = $senha = $confirmar_senha = "";
$nome_err = $email_err = $senha_err = $confirmar_senha_err = "";

// Processar dados do formulário quando o formulário é submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Validar nome
    if (empty(trim($_POST["nome"]))) {
        $nome_err = "Por favor, insira um nome.";
    } else {
        $nome = limpar_input($_POST["nome"]);
    }
    
    // Validar email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Por favor, insira um email.";
    } else {
        // Preparar uma declaração select
        $sql = "SELECT id FROM usuarios WHERE email = ?";
        
        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Vincular variáveis à declaração preparada como parâmetros
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            
            // Definir parâmetros
            $param_email = trim($_POST["email"]);
            
            // Tentar executar a declaração preparada
            if (mysqli_stmt_execute($stmt)) {
                // Armazenar resultado
                mysqli_stmt_store_result($stmt);
                
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    $email_err = "Este email já está em uso.";
                } else {
                    $email = limpar_input($_POST["email"]);
                }
            } else {
                echo "Oops! Algo deu errado. Por favor, tente novamente mais tarde.";
            }

            // Fechar declaração
            mysqli_stmt_close($stmt);
        }
    }
    
    // Validar senha
    if (empty(trim($_POST["senha"]))) {
        $senha_err = "Por favor, insira uma senha.";     
    } elseif (strlen(trim($_POST["senha"])) < 6) {
        $senha_err = "A senha deve ter pelo menos 6 caracteres.";
    } else {
        $senha = trim($_POST["senha"]);
    }
    
    // Validar confirmação de senha
    if (empty(trim($_POST["confirmar_senha"]))) {
        $confirmar_senha_err = "Por favor, confirme a senha.";     
    } else {
        $confirmar_senha = trim($_POST["confirmar_senha"]);
        if (empty($senha_err) && ($senha != $confirmar_senha)) {
            $confirmar_senha_err = "As senhas não coincidem.";
        }
    }
    
    // Verificar erros de entrada antes de inserir no banco de dados
    if (empty($nome_err) && empty($email_err) && empty($senha_err) && empty($confirmar_senha_err)) {
        
        // Preparar uma declaração de inserção
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
         
        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Vincular variáveis à declaração preparada como parâmetros
            mysqli_stmt_bind_param($stmt, "sss", $param_nome, $param_email, $param_senha);
            
            // Definir parâmetros
            $param_nome = $nome;
            $param_email = $email;
            $param_senha = password_hash($senha, PASSWORD_DEFAULT); // Cria um hash da senha
            
            // Tentar executar a declaração preparada
            if (mysqli_stmt_execute($stmt)) {
                // Redirecionar para a página de login
                header("location: login.php");
            } else {
                echo "Oops! Algo deu errado. Por favor, tente novamente mais tarde.";
            }

            // Fechar declaração
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<section class="container">
    <h2 class="titulo-secao">Registo de Utilizador</h2>
    
    <div class="formulario">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="form-registro">
            <div class="grupo-form">
                <input type="text" name="nome" placeholder="Nome completo" class="campo-form <?php echo (!empty($nome_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $nome; ?>">
                <span class="mensagem erro"><?php echo $nome_err; ?></span>
            </div>    
            
            <div class="grupo-form">
                <input type="email" name="email" placeholder="Email" class="campo-form <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $email; ?>">
                <span class="mensagem erro"><?php echo $email_err; ?></span>
            </div>
            
            <div class="grupo-form">
                <input type="password" name="senha" placeholder="Senha" class="campo-form <?php echo (!empty($senha_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $senha; ?>">
                <span class="mensagem erro"><?php echo $senha_err; ?></span>
            </div>
            
            <div class="grupo-form">
                <input type="password" name="confirmar_senha" placeholder="Confirmar senha" class="campo-form <?php echo (!empty($confirmar_senha_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $confirmar_senha; ?>">
                <span class="mensagem erro"><?php echo $confirmar_senha_err; ?></span>
            </div>
            
            <div class="grupo-form">
                <input type="submit" class="botao" value="Registar">
            </div>
            <p>Já tem uma conta? <a href="login.php" style="color: var(--secundaria);">Faça login aqui</a>.</p>
        </form>
    </div>
</section>

<script src="js/validacao.js"></script>
</body>
</html>
