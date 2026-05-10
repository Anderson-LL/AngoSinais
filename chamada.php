<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chamada - AngoSinais</title>
    <link rel="stylesheet" href="css/AngoSinais.css">
</head>

<body>

   <script src="https://unpkg.com/@zegocloud/zego-uikit-prebuilt/zego-uikit-prebuilt.js"></script>

    <script>
        const appID = 80213073;
        const serverSecret = "5a10dbcedbe0eba7f8bbf2e79ead448d";

        const userID = "user_" + Math.floor(Math.random() * 10000);
        const userName = "Usuário";

        const roomID = "AngoSinaisSala1";

        const kitToken = ZegoUIKitPrebuilt.generateKitTokenForTest(
            appID,
            serverSecret,
            roomID,
            userID,
            userName
        );

        const zp = ZegoUIKitPrebuilt.create(kitToken);

        zp.joinRoom({
            container: document.querySelector(".video-call-interface"),

            scenario: {
                mode: ZegoUIKitPrebuilt.OneONoneCall,
            },

            showScreenSharingButton: false,
            showTextChat: false,
            showUserList: false,
            showPreJoinView: false,
        });
    </script>
    <?php include_once 'includes/header.php'; ?>

    <main>
        <section class="video-call-interface">
            <h1>Sua Chamada AngoSinais</h1>
            <div class="video-streams">
                <div class="video-container local-video">
                    <video id="localVideo" autoplay muted></video>
                    <p>Você</p>
                </div>
                <div class="video-container remote-video">
                    <video id="interpreterVideo" autoplay></video>
                    <p>Intérprete</p>
                </div>

            </div>
            <div class="call-controls">
                <button id="endCallBtn" class="btn-danger">Terminar Chamada</button>
                <button id="muteAudioBtn" class="btn-secondary">Silenciar Áudio</button>
                <button id="toggleVideoBtn" class="btn-secondary">Desligar Vídeo</button>
            </div>
            <p id="callStatus">Aguardando intérprete...</p>
        </section>


      <!--   <div class="video-wrapper">
            <div id="local-video"></div>
            <div id="remote-video"></div>
        </div> -->
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/scriptSinais.js" type="module"></script>
    <script src="js/webrtc.js"></script>
</body>

</html>