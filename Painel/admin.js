let lastNotificationId = 0;
let currentUserId = null;

// Função para buscar notificações
async function fetchNotifications() {
    try {
        const response = await fetch('api/actions.php?action=get_notifications');
        const data = await response.json();
        
        if (data.success) {
            updateNotificationList(data.notifications);
        }
    } catch (error) {
        console.error('Erro ao buscar notificações:', error);
    }
}

// Atualiza a lista na tela
function updateNotificationList(notifications) {
    const list = document.getElementById('notificationList');
    
    if (notifications.length === 0) return;

    // Se houver novas notificações (baseado no ID da primeira)
    if (notifications[0].id > lastNotificationId) {
        list.innerHTML = '';
        notifications.forEach(notif => {
            const li = document.createElement('li');
            li.className = 'notification-item';
            
            const badgeClass = notif.type === 'registration' ? 'badge-registration' : 'badge-call';
            const badgeText = notif.type === 'registration' ? 'Cadastro' : 'Chamada';
            
            li.innerHTML = `
                <span class="badge ${badgeClass}">${badgeText}</span>
                <span class="message">${notif.message}</span>
                <span class="time">${new Date(notif.created_at).toLocaleTimeString()}</span>
            `;
            list.appendChild(li);
        });
        lastNotificationId = notifications[0].id;
        
        // Tocar um som ou alerta visual se quiser
        console.log("Nova atividade detectada!");
    }
}

// Simular Cadastro
async function simulateRegistration() {
    const name = document.getElementById('userName').value;
    const email = document.getElementById('userEmail').value;
    
    if (!name || !email) return alert('Preencha os campos');

    const formData = new FormData();
    formData.append('name', name);
    formData.append('email', email);

    const response = await fetch('api/actions.php?action=register', {
        method: 'POST',
        body: formData
    });
    const data = await response.json();

    if (data.success) {
        currentUserId = data.user_id;
        document.getElementById('loggedUser').innerText = name;
        document.getElementById('registrationForm').style.display = 'none';
        document.getElementById('callForm').style.display = 'block';
        fetchNotifications();
    }
}

// Simular Chamada
async function simulateCall() {
    const typeId = document.getElementById('interpreterType').value;
    
    const formData = new FormData();
    formData.append('user_id', currentUserId);
    formData.append('type_id', typeId);

    const response = await fetch('api/actions.php?action=call_interpreter', {
        method: 'POST',
        body: formData
    });
    const data = await response.json();

    if (data.success) {
        alert('Chamada realizada com sucesso!');
        fetchNotifications();
    }
}

// Polling: Verificar novas notificações a cada 3 segundos
setInterval(fetchNotifications, 3000);

// Carga inicial
fetchNotifications();
