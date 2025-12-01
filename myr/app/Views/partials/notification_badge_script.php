<script>
// Función para cargar contador de notificaciones no leídas
async function loadNotificationCount() {
    try {
        const response = await fetch('<?= base_url('user/notifications') ?>?offset=0&limit=1', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        if (response.ok) {
            const data = await response.json();
            const badge = document.getElementById('profile-notification-badge');
            
            if (badge && data.unread_count > 0) {
                badge.textContent = data.unread_count > 99 ? '99+' : data.unread_count;
                badge.classList.remove('hidden');
            } else if (badge) {
                badge.classList.add('hidden');
            }
        }
    } catch (error) {
        console.log('No se pudieron cargar las notificaciones');
    }
}

// Cargar contador al cargar la página si el usuario está autenticado
if (<?= session('logged_in') ? 'true' : 'false' ?>) {
    // Cargar inmediatamente
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', loadNotificationCount);
    } else {
        loadNotificationCount();
    }
    
    // Actualizar cada 30 segundos
    setInterval(loadNotificationCount, 30000);
}
</script>
