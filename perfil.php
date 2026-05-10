<?php
// Incluir o cabeçalho
include_once 'includes/header.php';

// Verificar se o utilizador está logado, se não, redirecionar para a página de login
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

// Definir variáveis e inicializar com valores vazios
$nova_senha = $confirmar_senha = "";
$nova_senha_err = $confirmar_senha_err = "";
$upload_err = $upload_success = "";

// Processar dados do formulário quando o formulário é submetido
if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // Verificar se é uma atualização de senha
    if(isset($_POST["atualizar_senha"])) {
        // Validar nova senha
        if(empty(trim($_POST["nova_senha"]))){
            $nova_senha_err = "Por favor, insira a nova senha.";     
        } elseif(strlen(trim($_POST["nova_senha"])) < 6){
            $nova_senha_err = "A senha deve ter pelo menos 6 caracteres.";
        } else{
            $nova_senha = trim($_POST["nova_senha"]);
        }
        
        // Validar confirmação de senha
        if(empty(trim($_POST["confirmar_senha"]))){
            $confirmar_senha_err = "Por favor, confirme a senha.";
        } else{
            $confirmar_senha = trim($_POST["confirmar_senha"]);
            if(empty($nova_senha_err) && ($nova_senha != $confirmar_senha)){
                $confirmar_senha_err = "As senhas não coincidem.";
            }
        }
        
        // Verificar erros de entrada antes de atualizar o banco de dados
        if(empty($nova_senha_err) && empty($confirmar_senha_err)){
            // Preparar uma declaração de atualização
            $sql = "UPDATE usuarios SET senha = ? WHERE id = ?";
            
            if($stmt = mysqli_prepare($conn, $sql)){
                // Vincular variáveis à declaração preparada como parâmetros
                mysqli_stmt_bind_param($stmt, "si", $param_senha, $param_id);
                
                // Definir parâmetros
                $param_senha = password_hash($nova_senha, PASSWORD_DEFAULT);
                $param_id = $_SESSION["id"];
                
                // Tentar executar a declaração preparada
                if(mysqli_stmt_execute($stmt)){
                    // Senha atualizada com sucesso
                    $upload_success = "Senha atualizada com sucesso.";
                } else{
                    echo "Oops! Algo deu errado. Por favor, tente novamente mais tarde.";
                }

                // Fechar declaração
                mysqli_stmt_close($stmt);
            }
        }
    }
    
    // Verificar se é um upload de foto
    if(isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $allowed = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png");
        $filename = $_FILES["foto"]["name"];
        $filetype = $_FILES["foto"]["type"];
        $filesize = $_FILES["foto"]["size"];
    
        // Verificar extensão do arquivo
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        if(!array_key_exists($ext, $allowed)) {
            $upload_err = "Erro: Por favor, selecione um formato de arquivo válido.";
        }
    
        // Verificar tamanho do arquivo - máximo 5MB
        $maxsize = 5 * 1024 * 1024;
        if($filesize > $maxsize) {
            $upload_err = "Erro: O tamanho do arquivo excede o limite de 5MB.";
        }
    
        // Verificar tipo MIME
        if(in_array($filetype, $allowed)) {
            // Verificar se o arquivo existe antes de fazer o upload
            if(file_exists("uploads/" . $_SESSION["id"] . "_" . $filename)) {
                $upload_err = "Erro: O arquivo já existe.";
            } else {
                $new_filename = $_SESSION["id"] . "_" . time() . "." . $ext;
                
                if(move_uploaded_file($_FILES["foto"]["tmp_name"], "uploads/" . $new_filename)) {
                    // Atualizar o nome da foto no banco de dados
                    $sql = "UPDATE usuarios SET foto = ? WHERE id = ?";
                    
                    if($stmt = mysqli_prepare($conn, $sql)) {
                        mysqli_stmt_bind_param($stmt, "si", $param_foto, $param_id);
                        
                        $param_foto = $new_filename;
                        $param_id = $_SESSION["id"];
                        
                        if(mysqli_stmt_execute($stmt)) {
                            // Atualizar a sessão com o novo nome da foto
                            $_SESSION["foto"] = $new_filename;
                            $upload_success = "Foto de perfil atualizada com sucesso.";
                        } else {
                            $upload_err = "Erro ao atualizar a foto no banco de dados.";
                        }
                        
                        mysqli_stmt_close($stmt);
                    }
                } else {
                    $upload_err = "Erro ao fazer upload da foto.";
                }
            }
        } else {
            $upload_err = "Erro: Há um problema com o formato do arquivo. Por favor, tente novamente.";
        }
    }
}

// Buscar informações atualizadas do utilizador
$sql = "SELECT nome, email, foto FROM usuarios WHERE id = ?";
if($stmt = mysqli_prepare($conn, $sql)){
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $_SESSION["id"];
    
    if(mysqli_stmt_execute($stmt)){
        mysqli_stmt_store_result($stmt);
        
        if(mysqli_stmt_num_rows($stmt) == 1){
            mysqli_stmt_bind_result($stmt, $nome, $email, $foto);
            mysqli_stmt_fetch($stmt);
            
            // Atualizar a sessão com os dados mais recentes
            $_SESSION["nome"] = $nome;
            $_SESSION["email"] = $email;
            $_SESSION["foto"] = $foto;
        }
    }
    
    mysqli_stmt_close($stmt);
}
?>

<section class="container">
    <h2 class="titulo-secao">Perfil do Utilizador</h2>
    
    <?php 
    if(!empty($upload_err)){
        echo '<div class="mensagem erro">' . $upload_err . '</div>';
    }
    if(!empty($upload_success)){
        echo '<div class="mensagem sucesso">' . $upload_success . '</div>';
    }
    ?>
    
    <div class="card">
        <div class="perfil-info">
            <img src="<?php echo file_exists('uploads/' . $_SESSION["foto"]) ? 'uploads/' . $_SESSION["foto"] : 'uploads/default.jpg'; ?>" alt="Foto de perfil" class="foto-perfil">
            <h1><?php echo htmlspecialchars($_SESSION["nome"]); ?></h1>
            
            <div class="perfil-dados">
                <div class="perfil-item">
                    <span class="perfil-label">Email:</span>
                    <span><?php echo htmlspecialchars($_SESSION["email"]); ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <h3 class="titulo-secao">Atualizar Foto de Perfil</h3>
        <div class="formulario">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                <div class="grupo-form">
                    <input type="file" name="foto" class="campo-form">
                </div>
                <div class="grupo-form">
                    <input type="submit" class="botao" value="Atualizar Foto">
                </div>
            </form>
        </div>
    </div>
    
    <div class="card">
        <h3 class="titulo-secao">Alterar Senha</h3>
        <div class="formulario">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="grupo-form">
                    <input type="password" name="nova_senha" placeholder="Nova senha" class="campo-form <?php echo (!empty($nova_senha_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $nova_senha; ?>">
                    <span class="mensagem erro"><?php echo $nova_senha_err; ?></span>
                </div>
                
                <div class="grupo-form">
                    <input type="password" name="confirmar_senha" placeholder="Confirmar nova senha" class="campo-form <?php echo (!empty($confirmar_senha_err)) ? 'is-invalid' : ''; ?>">
                    <span class="mensagem erro"><?php echo $confirmar_senha_err; ?></span>
                </div>
                
                <div class="grupo-form">
                    <input type="submit" name="atualizar_senha" class="botao" value="Alterar Senha">
                </div>
            </form>
        </div>
    </div>
    
    <div class="grupo-form">
        <a href="sucesso.php" class="botao" style="display: block; text-align: center; text-decoration: none; margin-top: 20px;">Voltar à Página de Sucesso</a>
    </div>
</section>

<script src="js/script.js"></script>
</body>
</html>
