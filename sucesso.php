<?php
// Incluir o cabeçalho
include_once 'includes/header.php';

// Verificar se o utilizador está logado, se não, redirecionar para a página de login
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>

<section class="container">
    <div class="card">
        <div class="mensagem sucesso" style="margin-bottom: 20px;">
            <h2>Login realizado com sucesso!</h2>
            <p>Bem-vindo(a) de volta, <?php echo htmlspecialchars($_SESSION["nome"]); ?>!</p>
        </div>
        
        <div class="perfil-info">
            <img src="<?php echo file_exists('uploads/' . $_SESSION["foto"]) ? 'uploads/' . $_SESSION["foto"] : 'uploads/default.jpg'; ?>" alt="Foto de perfil" class="foto-perfil">
            <h1><?php echo htmlspecialchars($_SESSION["nome"]); ?></h1>
            <p class="cabecalho-sub-titulo">Área do Utilizador</p>
        </div>
    </div>


<!--==================== essas aqui em abaixo são novas que te falei/È DO AQUELES SABES 1=================-->




<!--

    <section class="featured">
        <div class="container featured_container">
            <div class="post_thumbnail">
                <img src="images/logo.png">
            </div>
            <div class="post_info">
                <a href="" class="category_button">wild life</a>
                <h2 class="post_title"><a href="">cada dia a vida é super fixe pah,
                     se não sabes vai dormir feio</a></h2>
                     <p>
                        O utilizador pode iniciar uma videochamada de forma rápida e fácil diretamente no nosso
                         website, através da nossa aplicação móvel dedicada, 
                        ou até mesmo clicando num link específico do WhatsApp que o direciona para a nossa plataforma de chamadas
                     </p>
                     <div class="post_author">
                        <div class="post_author-info">
                            <img src="images/eu.JPG">
                        </div>
                        <post_author-info>
                            <h5>by: Anderson Lopes</h5>
                            <small>fevereiro 4, 2026 - 14:00</small>
                        </post_author-info>
                     </div>
            </div>

        </div>

    </section>

<!--==================== tambem ~sao novas essas/È DO AQUELES SABES 2=================-->



<!--
<section class="posts">
    <div class="container posts_container">
        <article class="post">
            <div class="post_thumbnail">
                <img src="images/Carro.jpg">
            </div>
            <div class="post_info">
                <a href="" class="category_button">wild life</a>
                <h3 class="post_title">
                    <a href="">aaaaaaaaaa aaaaaaaaaa aaaaaaaaaaaa aaaaaaaaaaaaaa aaaaaaaaaaaa
                        aaaaaaaaaaaaa
                    </a>

                </h3>
                <p class="post_body"> 
                    O Fisco já divulgou os prazos para 2026. Um dos primeiros momentos de preparação para a entrega do IRS diz respeito à comunicação às finanças do agregado familiar.
                     Magda Moura Canas, porta-voz da Deco Proteste, explica tudo o que se deve fazer 
                </p>
                <div class="post_author">
                    <div class="post_author-avatar">
                        <img src="images/Carro.jpg">
                    </div>
                    <div class="post_author-infro">
                        <h5>By: Milton </h5>
                        <small> agosto 1, 2026 - 20:00</small>
                    </div>
                </div>
            </div>

        </article>
    </div>

</section>
<section class="posts">
    <div class="container posts_container">
        <article class="post">
            <div class="post_thumbnail">
                <img src="images/Carro.jpg">
            </div>
            <div class="post_info">
                <a href="" class="category_button">wild life</a>
                <h3 class="post_title">
                    <a href="">aaaaaaaaaa aaaaaaaaaa aaaaaaaaaaaa aaaaaaaaaaaaaa aaaaaaaaaaaa
                        aaaaaaaaaaaaa
                    </a>

                </h3>
                <p class="post_body"> 
                    O Fisco já divulgou os prazos para 2026. Um dos primeiros momentos de preparação para a entrega do IRS diz respeito à comunicação às finanças do agregado familiar.
                     Magda Moura Canas, porta-voz da Deco Proteste, explica tudo o que se deve fazer 
                </p>
                <div class="post_author">
                    <div class="post_author-avatar">
                        <img src="images/Carro.jpg">
                    </div>
                    <div class="post_author-infro">
                        <h5>By: Milton </h5>
                        <small> agosto 1, 2026 - 20:00</small>
                    </div>
                </div>
            </div>

        </article>
    </div>

</section>
<section class="posts">
    <div class="container posts_container">
        <article class="post">
            <div class="post_thumbnail">
                <img src="images/Carro.jpg">
            </div>
            <div class="post_info">
                <a href="" class="category_button">wild life</a>
                <h3 class="post_title">
                    <a href="">aaaaaaaaaa aaaaaaaaaa aaaaaaaaaaaa aaaaaaaaaaaaaa aaaaaaaaaaaa
                        aaaaaaaaaaaaa
                    </a>

                </h3>
                <p class="post_body"> 
                    O Fisco já divulgou os prazos para 2026. Um dos primeiros momentos de preparação para a entrega do IRS diz respeito à comunicação às finanças do agregado familiar.
                     Magda Moura Canas, porta-voz da Deco Proteste, explica tudo o que se deve fazer 
                </p>
                <div class="post_author">
                    <div class="post_author-avatar">
                        <img src="images/Carro.jpg">
                    </div>
                    <div class="post_author-infro">
                        <h5>By: Milton </h5>
                        <small> agosto 1, 2026 - 20:00</small>
                    </div>
                </div>
            </div>

        </article>
    </div>

</section>
<section class="posts">
    <div class="container posts_container">
        <article class="post">
            <div class="post_thumbnail">
                <img src="images/Carro.jpg">
            </div>
            <div class="post_info">
                <a href="" class="category_button">wild life</a>
                <h3 class="post_title">
                    <a href="">aaaaaaaaaa aaaaaaaaaa aaaaaaaaaaaa aaaaaaaaaaaaaa aaaaaaaaaaaa
                        aaaaaaaaaaaaa
                    </a>

                </h3>
                <p class="post_body"> 
                    O Fisco já divulgou os prazos para 2026. Um dos primeiros momentos de preparação para a entrega do IRS diz respeito à comunicação às finanças do agregado familiar.
                     Magda Moura Canas, porta-voz da Deco Proteste, explica tudo o que se deve fazer 
                </p>
                <div class="post_author">
                    <div class="post_author-avatar">
                        <img src="images/Carro.jpg">
                    </div>
                    <div class="post_author-infro">
                        <h5>By: Milton </h5>
                        <small> agosto 1, 2026 - 20:00</small>
                    </div>
                </div>
            </div>

        </article>
    </div>

</section>



<section class="posts">
    <div class="container posts_container">
        <article class="post">
            <div class="post_thumbnail">
                <img src="images/Carro.jpg">
            </div>
            <div class="post_info">
                <a href="" class="category_button">wild life</a>
                <h3 class="post_title">
                    <a href="">aaaaaaaaaa aaaaaaaaaa aaaaaaaaaaaa aaaaaaaaaaaaaa aaaaaaaaaaaa
                        aaaaaaaaaaaaa
                    </a>

                </h3>
                <p class="post_body"> 
                    O Fisco já divulgou os prazos para 2026. Um dos primeiros momentos de preparação para a entrega do IRS diz respeito à comunicação às finanças do agregado familiar.
                     Magda Moura Canas, porta-voz da Deco Proteste, explica tudo o que se deve fazer 
                </p>
                <div class="post_author">
                    <div class="post_author-avatar">
                        <img src="images/Carro.jpg">
                    </div>
                    <div class="post_author-infro">
                        <h5>By: Milton </h5>
                        <small> agosto 1, 2026 - 20:00</small>
                    </div>
                </div>
            </div>

        </article>
    </div>

</section>











<!--===========aqui está tudo bem pq são atingas=========-->

    
    <div class="card">
        <h2 class="titulo-secao">Opções Disponíveis</h2>
        <div class="perfil-dados">
            <div class="perfil-item">
                <span class="perfil-label">Perfil</span>
                <span>Gerencie os seus dados e foto de perfil</span>
            </div>
            <div class="perfil-item">
                <span class="perfil-label">Segurança</span>
                <span>Altere a sua senha quando necessário</span>
            </div>
            <div class="perfil-item">
                <span class="perfil-label">Logout</span>
                <span>Encerre a sua sessão quando terminar</span>
            </div>
        </div>
    </div>
    
    <div class="grupo-form" style="display: flex; gap: 20px; margin-top: 20px;">
        <a href="perfil.php" class="botao" style="display: block; text-align: center; text-decoration: none; flex: 1;">Ir para o Perfil</a>
        <a href="logout.php" class="botao" style="display: block; text-align: center; text-decoration: none; flex: 1;">Sair</a>
    </div>
</section>

<script src="js/script.js"></script>
</body>
</html>
