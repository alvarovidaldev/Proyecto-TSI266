
document.addEventListener('DOMContentLoaded', function() {
    
  
    const statusItems = document.querySelectorAll('.status-item');
    const optionCards = document.querySelectorAll('.option-card');
    const logoutBtn = document.querySelector('.logout-btn');
    
    function updateTime() {
        const timeElement = document.querySelector('.status-value');
        if (timeElement && timeElement.textContent.includes(':')) {
            const now = new Date();
            const timeString = now.toLocaleTimeString('es-ES');
            timeElement.textContent = `✅ ${timeString}`;
        }
    }
    
   
    setInterval(updateTime, 1000);
    
    
    function simulateSystemStatus() {
        statusItems.forEach((item, index) => {
            if (index === 2) { // Usuarios activos
                const users = Math.floor(Math.random() * 5) + 1;
                const statusValue = item.querySelector('.status-value');
                if (users === 1) {
                    item.className = 'status-item warning';
                    statusValue.textContent = `⚠️ ${users} conectado`;
                } else {
                    item.className = 'status-item good';
                    statusValue.textContent = `✅ ${users} conectados`;
                }
            }
        });
    }
    
  
    setInterval(simulateSystemStatus, 10000);
    
   
    optionCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
            this.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
        
    
        card.addEventListener('mousedown', function() {
            this.style.transform = 'translateY(-5px) scale(0.98)';
        });
        
        card.addEventListener('mouseup', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
    });
    
  
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const confirmLogout = confirm('¿Está seguro que desea cerrar sesión?');
            if (confirmLogout) {
               
                showNotification('Cerrando sesión...', 'info');
                
              
                setTimeout(() => {
                    window.location.href = this.href;
                }, 1000);
            }
        });
    }
    
    
    function showNotification(message, type = 'info') {
       
        const existingNotification = document.querySelector('.notification');
        if (existingNotification) {
            existingNotification.remove();
        }
        
       
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <span class="notification-text">${message}</span>
            <button class="notification-close">&times;</button>
        `;
        
       
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#d4edda' : type === 'error' ? '#f8d7da' : '#d1ecf1'};
            color: ${type === 'success' ? '#155724' : type === 'error' ? '#721c24' : '#0c5460'};
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideInRight 0.3s ease-out;
            max-width: 300px;
            font-size: 14px;
            border: 1px solid ${type === 'success' ? '#c3e6cb' : type === 'error' ? '#f5c6cb' : '#bee5eb'};
        `;
        
       
        document.body.appendChild(notification);
        
       
        const closeBtn = notification.querySelector('.notification-close');
        closeBtn.addEventListener('click', () => {
            notification.remove();
        });
        
        closeBtn.style.cssText = `
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            padding: 0;
            line-height: 1;
        `;
        
        
        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.animation = 'slideOutRight 0.3s ease-in';
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    }
    
    
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
    
    
    const userRole = document.querySelector('.user-role').textContent.toLowerCase();
    
    switch (userRole) {
        case 'admin':
            initAdminFeatures();
            break;
        case 'security':
            initSecurityFeatures();
            break;
        case 'maintenance':
            initMaintenanceFeatures();
            break;
        default:
            initResidentFeatures();
    }
    
    
    function initAdminFeatures() {
        console.log('Inicializando funciones de administrador');
      
    }
    
    function initSecurityFeatures() {
        console.log('Inicializando funciones de seguridad');
       
    }
    
    function initMaintenanceFeatures() {
        console.log('Inicializando funciones de mantenimiento');
   
    }
    
    function initResidentFeatures() {
        console.log('Inicializando funciones de residente');
      
    }
    
   
    window.addEventListener('error', function(e) {
        console.error('Error en el dashboard:', e.error);
        showNotification('Ha ocurrido un error inesperado', 'error');
    });
    
    
    window.addEventListener('beforeunload', function(e) {
       
        const hasUnsavedData = false; 
        
        if (hasUnsavedData) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
    
    
    setTimeout(() => {
        const userName = document.querySelector('.welcome-text strong').textContent;
        showNotification(`¡Bienvenido/a, ${userName}!`, 'success');
    }, 500);
    
    
    let inactivityTimer;
    const INACTIVITY_TIME = 30 * 60 * 1000; 
    
    function resetInactivityTimer() {
        clearTimeout(inactivityTimer);
        inactivityTimer = setTimeout(() => {
            showNotification('Sesión expirada por inactividad', 'error');
            setTimeout(() => {
                window.location.href = '/logout';
            }, 2000);
        }, INACTIVITY_TIME);
    }
    
    
    ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(event => {
        document.addEventListener(event, resetInactivityTimer, true);
    });
    
    
    resetInactivityTimer();
});