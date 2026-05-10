// WebRTC - Lógica de Videochamadas para AngoSinais

let localStream;
let peerConnections = {};
let callId = null;

// Configuração dos servidores STUN/TURN (usar servidores públicos para demonstração)
const configuration = {
    iceServers: [
        { urls: 'stun:stun.l.google.com:19302' },
        { urls: 'stun:stun1.l.google.com:19302' }
    ]
};

// Elementos do DOM
const localVideo = document.getElementById('localVideo');
const interpreterVideo = document.getElementById('interpreterVideo');
const participantVideo = document.getElementById('participantVideo');
const endCallBtn = document.getElementById('endCallBtn');
const muteAudioBtn = document.getElementById('muteAudioBtn');
const toggleVideoBtn = document.getElementById('toggleVideoBtn');
const callStatus = document.getElementById('callStatus');

// Inicializar a chamada quando a página carregar
document.addEventListener('DOMContentLoaded', async function() {
    try {
        // Solicitar acesso à câmara e microfone
        localStream = await navigator.mediaDevices.getUserMedia({
            video: true,
            audio: true
        });

        // Exibir o vídeo local
        localVideo.srcObject = localStream;

        // Atualizar status
        callStatus.textContent = 'Conectando com intérprete...';

        // Iniciar chamada no backend
        await iniciarChamada();

        // Simular conexão com intérprete (em produção, isto seria feito via WebSocket/SignalR)
        setTimeout(() => {
            callStatus.textContent = 'Intérprete conectado. Chamada em curso.';
            simularConexaoInterprete();
        }, 2000);

    } catch (error) {
        console.error('Erro ao aceder à câmara/microfone:', error);
        callStatus.textContent = 'Erro: Não foi possível aceder à câmara ou microfone.';
        alert('Por favor, permita o acesso à câmara e ao microfone para utilizar este serviço.');
    }
});

// Função para iniciar a chamada no backend
async function iniciarChamada() {
    try {
        const response = await fetch('api/iniciar_chamada.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                tipo: 'video',
                timestamp: new Date().toISOString()
            })
        });

        const data = await response.json();
        
        if (data.sucesso) {
            callId = data.chamada_id;
            console.log('Chamada iniciada com ID:', callId);
        } else {
            throw new Error(data.mensagem || 'Erro ao iniciar chamada');
        }
    } catch (error) {
        console.error('Erro ao iniciar chamada:', error);
        callStatus.textContent = 'Erro ao conectar com o servidor.';
    }
}

// Simular conexão com intérprete (em produção, usar WebRTC real)
function simularConexaoInterprete() {
    // Em produção, aqui seria estabelecida uma conexão WebRTC real
    // com o intérprete através de sinalização via WebSocket
    
    // Para demonstração, vamos apenas mostrar o vídeo local no espaço do intérprete
    // (simulando que o intérprete está conectado)
    
    // Nota: Numa implementação real, seria necessário:
    // 1. Servidor de sinalização (WebSocket/Socket.io)
    // 2. Troca de ofertas/respostas SDP
    // 3. Troca de candidatos ICE
    // 4. Estabelecimento de conexões peer-to-peer
}

// Criar conexão peer-to-peer
function criarPeerConnection(peerId) {
    const peerConnection = new RTCPeerConnection(configuration);

    // Adicionar streams locais à conexão
    localStream.getTracks().forEach(track => {
        peerConnection.addTrack(track, localStream);
    });

    // Lidar com streams remotos
    peerConnection.ontrack = (event) => {
        console.log('Stream remoto recebido de:', peerId);
        
        // Atribuir o stream ao vídeo apropriado
        if (peerId === 'interpreter') {
            interpreterVideo.srcObject = event.streams[0];
        } else if (peerId === 'participant') {
            participantVideo.srcObject = event.streams[0];
        }
    };

    // Lidar com candidatos ICE
    peerConnection.onicecandidate = (event) => {
        if (event.candidate) {
            // Enviar candidato ICE para o peer via servidor de sinalização
            enviarCandidatoICE(peerId, event.candidate);
        }
    };

    // Monitorar estado da conexão
    peerConnection.onconnectionstatechange = () => {
        console.log('Estado da conexão com', peerId, ':', peerConnection.connectionState);
    };

    peerConnections[peerId] = peerConnection;
    return peerConnection;
}

// Enviar candidato ICE (simulado - em produção, usar WebSocket)
function enviarCandidatoICE(peerId, candidate) {
    // Em produção, enviar via WebSocket para o servidor de sinalização
    console.log('Enviando candidato ICE para', peerId, candidate);
}

// Terminar chamada
endCallBtn.addEventListener('click', async function() {
    // Parar todos os tracks do stream local
    if (localStream) {
        localStream.getTracks().forEach(track => track.stop());
    }

    // Fechar todas as conexões peer
    Object.values(peerConnections).forEach(pc => pc.close());
    peerConnections = {};

    // Notificar o backend
    if (callId) {
        try {
            await fetch('api/estado_chamada.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    chamada_id: callId,
                    estado: 'terminada'
                })
            });
        } catch (error) {
            console.error('Erro ao terminar chamada:', error);
        }
    }

    // Redirecionar para a página inicial
    window.location.href = 'index.php';
});

// Silenciar/ativar áudio
let audioMuted = false;
muteAudioBtn.addEventListener('click', function() {
    if (localStream) {
        const audioTrack = localStream.getAudioTracks()[0];
        if (audioTrack) {
            audioMuted = !audioMuted;
            audioTrack.enabled = !audioMuted;
            muteAudioBtn.textContent = audioMuted ? 'Ativar Áudio' : 'Silenciar Áudio';
        }
    }
});

// Ligar/desligar vídeo
let videoEnabled = true;
toggleVideoBtn.addEventListener('click', function() {
    if (localStream) {
        const videoTrack = localStream.getVideoTracks()[0];
        if (videoTrack) {
            videoEnabled = !videoEnabled;
            videoTrack.enabled = videoEnabled;
            toggleVideoBtn.textContent = videoEnabled ? 'Desligar Vídeo' : 'Ligar Vídeo';
        }
    }
});

// Lidar com o fecho da janela
window.addEventListener('beforeunload', function() {
    if (localStream) {
        localStream.getTracks().forEach(track => track.stop());
    }
    Object.values(peerConnections).forEach(pc => pc.close());
});

