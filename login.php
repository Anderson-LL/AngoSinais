<?php
// Incluir o cabeçalho
include_once 'includes/header.php';

// Definir variáveis e inicializar com valores vazios
$email = $senha = "";
$email_err = $senha_err = $login_err = "";

// Processar dados do formulário quando o formulário é submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Verificar se o email está vazio
    if (empty(trim($_POST["email"]))) {
        $email_err = "Por favor, insira o seu email.";
    } else {
        $email = limpar_input($_POST["email"]);
    }
    
    // Verificar se a senha está vazia
    if (empty(trim($_POST["senha"]))) {
        $senha_err = "Por favor, insira a sua senha.";
    } else {
        $senha = trim($_POST["senha"]);
    }
    
    // Validar credenciais
    if (empty($email_err) && empty($senha_err)) {
        // Preparar uma declaração select
        $sql = "SELECT id, nome, email, senha, foto, role FROM usuarios WHERE email = ?";
        
        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Vincular variáveis à declaração preparada como parâmetros
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            
            // Definir parâmetros
            $param_email = $email;
            
            // Tentar executar a declaração preparada
            if (mysqli_stmt_execute($stmt)) {
                // Armazenar resultado
                mysqli_stmt_store_result($stmt);
                
                // Verificar se o email existe, se sim, verificar a senha
                if (mysqli_stmt_num_rows($stmt) == 1) {                    
                    // Vincular variáveis de resultado
                    mysqli_stmt_bind_result($stmt, $id, $nome, $email, $hashed_senha, $foto,$role);
                    if (mysqli_stmt_fetch($stmt)) {
                        if (password_verify($senha, $hashed_senha)) {
                            // Senha está correta, iniciar uma nova sessão
                            session_start();
                            
                            // Armazenar dados em variáveis de sessão
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["nome"] = $nome;
                            $_SESSION["email"] = $email;
                            $_SESSION["foto"] = $foto;
                            $_SESSION["role"] = $role;
                            
                            // Redirecionar o utilizador para a página de sucesso
                           if($role == "admin"){
                            header("location: dashboard.php");
                           } else{
                            header("location: sucesso.php");
                           }
                        } else {
                            // Senha não é válida, exibir mensagem de erro genérica
                            $login_err = "Email ou senha inválidos.";
                        }
                    }
                } else {
                    // Email não existe, exibir mensagem de erro genérica
                    $login_err = "Email ou senha inválidos.";
                }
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
    <h2 class="titulo-secao">Login</h2>
    
    <div class="formulario">
        <?php 
        if(!empty($login_err)){
            echo '<div class="mensagem erro">' . $login_err . '</div>';
        }        
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="form-login">
            <div class="grupo-form">
                <input type="email" name="email" placeholder="Email" class="campo-form <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $email; ?>">
                <span class="mensagem erro"><?php echo $email_err; ?></span>
            </div>    
            
            <div class="grupo-form">
                <input type="password" name="senha" placeholder="Senha" class="campo-form <?php echo (!empty($senha_err)) ? 'is-invalid' : ''; ?>">
                <span class="mensagem erro"><?php echo $senha_err; ?></span>
            </div>
            
            <div class="grupo-form">
                <input type="submit" class="botao" value="Entrar">
            </div>
            <p>Não tem uma conta? <a href="registro.php" style="color: var(--secundaria);">Registe-se agora</a>.</p>
        </form>
    </div>
</section>

<script src="js/validacao.js"></script>
</body>
</html>
